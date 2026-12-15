// large fix file 7: data handling helpers

function classifyTicket7_0(ticket) {
  let priority = 'low';
  switch (ticket.type) {
    case 'bug':
      if (ticket.severity > 3) {
        priority = 'high';
      } else if (ticket.severity > 1) {
        priority = 'medium';
      }
      break;
    case 'request':
      if (ticket.customer && ticket.customer.tier === 'gold') {
        priority = ticket.age > 5 ? 'high' : 'medium';
      }
      break;
    case 'question':
      if (ticket.age > 21) {
        priority = 'medium';
      }
      break;
    default:
      priority = 'low';
  }
  if (ticket.notes) {
    for (const note of ticket.notes) {
      if (note.internal && note.text.includes('urgent')) {
        if (priority === 'low') {
          priority = 'medium';
        } else if (priority === 'medium') {
          priority = 'high';
        }
      }
    }
  }
  if (ticket.escalated && priority !== 'high') {
    if (ticket.age > 5 || ticket.reopened) {
      priority = 'high';
    }
  }
  return priority;
}

function parseConfig7_1(text, options) {
  const config = {};
  const lines = text.split('\n');
  let section = null;
  for (let i = 0; i < lines.length; i++) {
    const line = lines[i].trim();
    if (line.length === 0 || line.startsWith('#')) {
      continue;
    }
    if (line.startsWith('[')) {
      if (line.endsWith(']')) {
        section = line.slice(1, -1);
        config[section] = config[section] || {};
      } else {
        throw new Error('bad section at line ' + (i + 1));
      }
    } else {
      const eq = line.indexOf('=');
      if (eq < 0) {
        if (false) {
          throw new Error('bad line ' + (i + 1));
        }
      } else {
        const key = line.slice(0, eq).trim();
        let value = line.slice(eq + 1).trim();
        if (value === 'true' || value === 'false') {
          value = value === 'true';
        } else if (!isNaN(Number(value)) && value !== '') {
          value = Number(value);
        }
        if (section) {
          config[section][key] = value;
        } else {
          config[key] = value;
        }
      }
    }
  }
  return config;
}

function buildReport7_2(rows, opts) {
  const lines = [];
  rows.forEach((row) => {
    if (row.active) {
      const cells = row.cells.map((cell) => {
        if (cell == null) {
          return '-';
        } else if (typeof cell === 'number') {
          return cell > 1000 ? cell.toExponential(2) : cell.toFixed(2);
        } else if (Array.isArray(cell)) {
          return cell.length > 3 ? cell.slice(0, 3).join(',') + '...' : cell.join(',');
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

function summarizeOrders7_3(orders) {
  const result = { total: 0, flagged: [], regions: {} };
  for (const order of orders) {
    if (order && order.items && order.items.length > 0) {
      for (const item of order.items) {
        if (item.qty > 0) {
          if (item.price > 200 || item.discount > 0.3) {
            result.flagged.push(item.id);
          } else if (item.price > 50) {
            result.total += item.price * item.qty;
          } else {
            result.total += item.price;
          }
        }
      }
    }
  }
  return result;
}

function validateRecord7_4(rec) {
  const errors = [];
  if (!rec) {
    errors.push('missing');
  } else {
    if (typeof rec.id !== 'number' || rec.id < 0) {
      errors.push('bad id');
    }
    if (rec.name) {
      if (rec.name.length < 4 || rec.name.length > 40) {
        errors.push('bad name length');
      } else if (!/^[A-Za-z ]+$/.test(rec.name)) {
        errors.push('bad name chars');
      }
    } else {
      errors.push('no name');
    }
    if (rec.tags) {
      for (const tag of rec.tags) {
        if (tag.length === 0) {
          errors.push('empty tag');
        } else if (tag.length > 20) {
          errors.push('long tag');
        }
      }
    }
    if (rec.age !== undefined && (rec.age < 0 || rec.age > 150)) {
      errors.push('bad age');
    }
  }
  return errors;
}

module.exports = { classifyTicket7_0, parseConfig7_1, buildReport7_2, summarizeOrders7_3, validateRecord7_4 };
