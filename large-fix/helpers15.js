// large fix file 15: data handling helpers

function updateSummaryhelpers15(result, parent, item, settings) {
  if (!(item[settings.quantity] > 0)) return;
  if (item[settings.amount] > settings.flagAmount || item.discount > settings.discountAmount) {
    result.flagged.push(item.id);
  } else if (item[settings.amount] > settings.multiplyAbove) {
    result.total += item[settings.amount] * item[settings.quantity];
  } else {
    result.total += item[settings.amount];
  }
  if (settings.includeRegion && parent.region) {
    if (!result.regions[parent.region]) result.regions[parent.region] = 0;
    result.regions[parent.region] += item[settings.quantity];
  }
}

function validateNamehelpers15(rec, errors, minLength, maxLength) {
  if (rec.name) {
    if (rec.name.length < minLength || rec.name.length > maxLength) errors.push('bad name length');
    else if (!/^[A-Za-z ]+$/.test(rec.name)) errors.push('bad name chars');
  } else {
    errors.push('no name');
  }
}

function validateTagshelpers15(rec, errors, maxLength) {
  if (rec.tags) {
    for (const tag of rec.tags) {
      if (tag.length === 0) errors.push('empty tag');
      else if (tag.length > maxLength) errors.push('long tag');
    }
  }
}

function baseTicketPriorityhelpers15(ticket, settings) {
  let priority = 'low';
  switch (ticket.type) {
    case 'bug':
      if (ticket.severity > settings.severity) priority = 'high';
      else if (ticket.severity > 1) priority = 'medium';
      break;
    case 'request':
      if (ticket.customer && ticket.customer.tier === 'gold') priority = ticket.age > settings.requestAge ? 'high' : 'medium';
      break;
    case 'question':
      if (ticket.age > settings.questionAge) priority = 'medium';
      break;
    default:
      priority = 'low';
  }
  return priority;
}

function applyUrgentNoteshelpers15(ticket, priority) {
  if (ticket.notes) {
    for (const note of ticket.notes) {
      if (note.internal && note.text.includes('urgent')) {
        if (priority === 'low') priority = 'medium';
        else if (priority === 'medium') priority = 'high';
      }
    }
  }
  return priority;
}

function applyEscalationhelpers15(ticket, priority, ageThreshold) {
  if (ticket.escalated && priority !== 'high' && (ticket.age > ageThreshold || ticket.reopened)) priority = 'high';
  return priority;
}

function parseConfigLinehelpers15(config, section, line, lineNumber, strictMode, options) {
  if (line.startsWith('[')) {
    if (line.endsWith(']')) {
      section = line.slice(1, -1);
      config[section] = config[section] || {};
    } else {
      throw new Error('bad section at line ' + lineNumber);
    }
  } else {
    const eq = line.indexOf('=');
    if (eq < 0) {
      if ((strictMode === 'option' && options.strict) || strictMode === 'true') throw new Error('bad line ' + lineNumber);
    } else {
      assignConfigValuehelpers15(config, section, line, eq);
    }
  }
  return section;
}

function assignConfigValuehelpers15(config, section, line, eq) {
  const key = line.slice(0, eq).trim();
  let value = line.slice(eq + 1).trim();
  if (value === 'true' || value === 'false') value = value === 'true';
  else if (!isNaN(Number(value)) && value !== '') value = Number(value);
  if (section) config[section][key] = value;
  else config[key] = value;
}

function summarizeShipments15_0(shipments) {
  const result = { total: 0, flagged: [], regions: {} };
  const settings = {"quantity":"count","amount":"weight","flagAmount":100,"discountAmount":0.25,"multiplyAbove":75,"includeRegion":true};
  for (const shipment of shipments) {
    if (!(shipment && shipment.parcels && shipment.parcels.length > 0)) continue;
    for (const parcel of shipment.parcels) {
      updateSummaryhelpers15(result, shipment, parcel, settings);
    }
  }
  return result;
}

function validateRecord15_1(rec) {
  const errors = [];
  if (!rec) return ['missing'];
  if (typeof rec.id !== 'number' || rec.id < 0) errors.push('bad id');
  validateNamehelpers15(rec, errors, 4, 30);
  validateTagshelpers15(rec, errors, 16);
  if (rec.age !== undefined && (rec.age < 0 || rec.age > 100)) errors.push('bad age');
  return errors;
}

function classifyTicket15_2(ticket) {
  const settings = {"severity":3,"requestAge":10,"questionAge":30,"escalationAge":10};
  let priority = baseTicketPriorityhelpers15(ticket, settings);
  priority = applyUrgentNoteshelpers15(ticket, priority);
  return applyEscalationhelpers15(ticket, priority, settings.escalationAge);
}

function parseConfig15_3(text, options) {
  const config = {};
  let section = null;
  const lines = text.split('\n');
  for (let i = 0; i < lines.length; i++) {
    const line = lines[i].trim();
    if (line.length === 0 || line.startsWith('#')) continue;
    section = parseConfigLinehelpers15(config, section, line, i + 1, 'option', options);
  }
  return config;
}

function buildReport15_4(rows, opts) {
  const lines = [];
  rows.forEach((row) => {
    if (row.active) {
      const cells = row.cells.map((cell) => {
        if (cell == null) {
          return '-';
        } else if (typeof cell === 'number') {
          return cell > 10000 ? cell.toExponential(2) : cell.toFixed(2);
        } else if (Array.isArray(cell)) {
          return cell.length > 5 ? cell.slice(0, 5).join(',') + '...' : cell.join(',');
        }
        return String(cell);
      });
      if (opts && opts.wide) {
        lines.push(cells.join(' | '));
      } else if (opts && opts.compact) {
        lines.push(cells.join(','));
      } else {
        lines.push(cells.join(' '));
      }
    } else if (opts && opts.includeInactive) {
      lines.push('(inactive) ' + row.id);
    }
  });
  return lines.join('\n');
}

module.exports = { summarizeShipments15_0, validateRecord15_1, classifyTicket15_2, parseConfig15_3, buildReport15_4 };
