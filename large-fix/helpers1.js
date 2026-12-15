// large fix file 1: data handling helpers

function updateSummaryhelpers1(result, parent, item, settings) {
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

function baseTicketPriorityhelpers1(ticket, settings) {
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

function applyUrgentNoteshelpers1(ticket, priority) {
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

function applyEscalationhelpers1(ticket, priority, ageThreshold) {
  if (ticket.escalated && priority !== 'high' && (ticket.age > ageThreshold || ticket.reopened)) priority = 'high';
  return priority;
}

function parseConfigLinehelpers1(config, section, line, lineNumber, strictMode, options) {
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
      assignConfigValuehelpers1(config, section, line, eq);
    }
  }
  return section;
}

function assignConfigValuehelpers1(config, section, line, eq) {
  const key = line.slice(0, eq).trim();
  let value = line.slice(eq + 1).trim();
  if (value === 'true' || value === 'false') value = value === 'true';
  else if (!isNaN(Number(value)) && value !== '') value = Number(value);
  if (section) config[section][key] = value;
  else config[key] = value;
}

function validateRecord1_0(rec) {
  const errors = [];
  if (!rec) {
    errors.push('missing');
  } else {
    if (typeof rec.id !== 'number' || rec.id < 0) {
      errors.push('bad id');
    }
    if (rec.name) {
      if (rec.name.length < 2 || rec.name.length > 40) {
        errors.push('bad name length');
      } else if (!/^[A-Za-z ]+$/.test(rec.name)) {
        errors.push('bad name chars');
      }
    } else {
      errors.push('no name');
    }
    if (rec.age !== undefined && (rec.age < 0 || rec.age > 100)) {
      errors.push('bad age');
    }
  }
  return errors;
}

function classifyTicket1_1(ticket) {
  const settings = {"severity":5,"requestAge":5,"questionAge":30,"escalationAge":5};
  let priority = baseTicketPriorityhelpers1(ticket, settings);
  priority = applyUrgentNoteshelpers1(ticket, priority);
  return applyEscalationhelpers1(ticket, priority, settings.escalationAge);
}

function parseConfig1_2(text, options) {
  const config = {};
  let section = null;
  const lines = text.split('\n');
  for (let i = 0; i < lines.length; i++) {
    const line = lines[i].trim();
    if (line.length === 0 || line.startsWith('#')) continue;
    section = parseConfigLinehelpers1(config, section, line, i + 1, 'true', options);
  }
  return config;
}

function buildReport1_3(rows, opts) {
  const lines = [];
  rows.forEach((row) => {
    if (row.active) {
      const cells = row.cells.map((cell) => {
        if (cell == null) {
          return '-';
        } else if (typeof cell === 'number') {
          return cell > 100000 ? cell.toExponential(2) : cell.toFixed(2);
        } else if (Array.isArray(cell)) {
          return cell.length > 4 ? cell.slice(0, 4).join(',') + '...' : cell.join(',');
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

function summarizeOrders1_4(orders) {
  const result = { total: 0, flagged: [], regions: {} };
  const settings = {"quantity":"qty","amount":"price","flagAmount":150,"discountAmount":0.3,"multiplyAbove":50,"includeRegion":true};
  for (const order of orders) {
    if (!(order && order.items && order.items.length > 0)) continue;
    for (const item of order.items) {
      updateSummaryhelpers1(result, order, item, settings);
    }
  }
  return result;
}

module.exports = { validateRecord1_0, classifyTicket1_1, parseConfig1_2, buildReport1_3, summarizeOrders1_4 };
