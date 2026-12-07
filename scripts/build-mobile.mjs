/**
 * NOOR Mobile Bundle Builder (Android APK & iOS via Capacitor)
 * Builds mobile-www/ with local Tailwind CSS, local Lucide icons, assets, and static HTML pages.
 */
import fs from 'node:fs';
import path from 'node:path';
import vm from 'node:vm';
import { execSync } from 'node:child_process';

const ROOT = path.resolve(import.meta.dirname, '..');
const OUT = path.join(ROOT, 'mobile-www');

const PAGES = ['home', 'quran', 'mushaf', 'prayer', 'azkar', 'seerah', 'library', 'audio', 'tools', 'academy', 'community', 'settings', 'tv'];
const LANGS = ['ar', 'fr', 'en'];

function ensureDir(dir) {
  fs.mkdirSync(dir, { recursive: true });
}

function copyDirSync(src, dest) {
  if (!fs.existsSync(src)) return;
  ensureDir(dest);
  for (const entry of fs.readdirSync(src, { withFileTypes: true })) {
    const s = path.join(src, entry.name);
    const d = path.join(dest, entry.name);
    if (entry.isDirectory()) copyDirSync(s, d);
    else fs.copyFileSync(s, d);
  }
}

function hasPhpCli() {
  try {
    execSync('php -v', { stdio: 'ignore' });
    return true;
  } catch {
    return false;
  }
}

/**
 * Parses a PHP array literal return file (e.g. resources/lang/ar.php or database/hadith_fiqh_manasik.php)
 * into a JS value by lexing tokens safely.
 */
function parsePhpValue(src) {
  // Strip <?php, declare(...);, comments outside strings, and leading "return"
  let i = 0;
  const n = src.length;

  function skipWsAndComments() {
    while (i < n) {
      const ch = src[i];
      if (/\s/.test(ch)) { i++; continue; }
      if (src.startsWith('<?php', i)) { i += 5; continue; }
      if (src.startsWith('declare(', i)) {
        const semi = src.indexOf(';', i);
        if (semi !== -1) { i = semi + 1; continue; }
      }
      if (src.startsWith('//', i)) {
        const nl = src.indexOf('\n', i);
        i = nl === -1 ? n : nl + 1;
        continue;
      }
      if (src.startsWith('/*', i)) {
        const end = src.indexOf('*/', i + 2);
        i = end === -1 ? n : end + 2;
        continue;
      }
      break;
    }
  }

  function readString(quote) {
    i++; // skip opening quote
    let out = '';
    while (i < n) {
      const ch = src[i];
      if (ch === '\\') {
        const next = src[i + 1];
        if (quote === "'") {
          if (next === "'" || next === '\\') { out += next; i += 2; continue; }
          out += '\\'; i++; continue;
        } else {
          if (next === 'n') { out += '\n'; i += 2; continue; }
          if (next === 'r') { out += '\r'; i += 2; continue; }
          if (next === 't') { out += '\t'; i += 2; continue; }
          if (next === '"' || next === '\\' || next === '$') { out += next; i += 2; continue; }
          out += next ?? ''; i += 2; continue;
        }
      }
      if (ch === quote) { i++; return out; }
      out += ch;
      i++;
    }
    return out;
  }

  function readExpr() {
    skipWsAndComments();
    if (src.startsWith('return', i) && /\s/.test(src[i + 6] || '')) {
      i += 6;
      skipWsAndComments();
    }
    const ch = src[i];
    if (ch === "'" || ch === '"') {
      let s = readString(ch);
      // Handle PHP string concatenation "."
      while (true) {
        skipWsAndComments();
        if (src[i] === '.') {
          i++;
          const rhs = readExpr();
          s += String(rhs);
        } else break;
      }
      return s;
    }
    if (ch === '[') {
      i++; // skip [
      const pairs = [];
      let isAssoc = false;
      while (i < n) {
        skipWsAndComments();
        if (src[i] === ']') { i++; break; }
        const first = readExpr();
        skipWsAndComments();
        if (src.startsWith('=>', i)) {
          isAssoc = true;
          i += 2;
          const val = readExpr();
          pairs.push([first, val]);
        } else {
          pairs.push([null, first]);
        }
        skipWsAndComments();
        if (src[i] === ',') i++;
      }
      if (!isAssoc) return pairs.map((p) => p[1]);
      const obj = {};
      for (const [k, v] of pairs) obj[k] = v;
      return obj;
    }
    if (src.startsWith('true', i)) { i += 4; return true; }
    if (src.startsWith('false', i)) { i += 5; return false; }
    if (src.startsWith('null', i)) { i += 4; return null; }
    const numMatch = src.slice(i).match(/^-?\d+(?:\.\d+)?/);
    if (numMatch) {
      i += numMatch[0].length;
      return Number(numMatch[0]);
    }
    throw new Error(`Unexpected token at ${i}: ${src.slice(i, i + 40)}`);
  }

  return readExpr();
}

function extractRepositoryData() {
  const repoSrc = fs.readFileSync(path.join(ROOT, 'app', 'Repository.php'), 'utf8');
  function extractReturnArray(methodName) {
    const idx = repoSrc.indexOf(`function ${methodName}`);
    if (idx === -1) return [];
    // Find the fallback "return [" after the "if ($pdo)" block
    const nextFn = repoSrc.indexOf('public static function', idx + 20);
    const body = repoSrc.slice(idx, nextFn === -1 ? repoSrc.length : nextFn);
    if (methodName === 'getAzkarItems' || methodName === 'getLibraryBooks') {
      const varName = methodName === 'getAzkarItems' ? '$items = [' : '$books = [';
      const vIdx = body.lastIndexOf(varName);
      if (vIdx !== -1) {
        const arrStart = body.indexOf('[', vIdx);
        return parsePhpValue(body.slice(arrStart));
      }
    }
    const retMatches = [...body.matchAll(/\n\s*return\s+\[/g)];
    const lastRet = retMatches[retMatches.length - 1];
    if (!lastRet) return [];
    const start = lastRet.index + lastRet[0].length - 1;
    return parsePhpValue(body.slice(start));
  }

  return {
    contentSources: extractReturnArray('getContentSources'),
    reciters: extractReturnArray('getReciters'),
    azkarCategories: extractReturnArray('getAzkarCategories'),
    azkarItems: extractReturnArray('getAzkarItems'),
    seerahSections: extractReturnArray('getSeerahSections'),
    libraryBooks: extractReturnArray('getLibraryBooks'),
    audioTracks: extractReturnArray('getAudioTracks'),
  };
}

function loadAppContext() {
  const langs = {
    ar: parsePhpValue(fs.readFileSync(path.join(ROOT, 'resources/lang/ar.php'), 'utf8')),
    fr: parsePhpValue(fs.readFileSync(path.join(ROOT, 'resources/lang/fr.php'), 'utf8')),
    en: parsePhpValue(fs.readFileSync(path.join(ROOT, 'resources/lang/en.php'), 'utf8')),
  };
  const kb = parsePhpValue(fs.readFileSync(path.join(ROOT, 'database/hadith_fiqh_manasik.php'), 'utf8'));
  const surahs114 = JSON.parse(fs.readFileSync(path.join(ROOT, 'database/surahs114.json'), 'utf8'));
  const names99 = JSON.parse(fs.readFileSync(path.join(ROOT, 'database/names99.json'), 'utf8'));
  const repo = extractRepositoryData();
  return { langs, kb, surahs114, names99, repo };
}

function iconsSvg(name, cls = 'w-5 h-5') {
  const esc = (s) => String(s).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
  const attrs = `class="${esc(cls)} shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"`;
  const map = {
    home: `<svg ${attrs}><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V19a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V9.5"/><path d="M10 21v-5a2 2 0 0 1 4 0v5"/></svg>`,
    mushaf: `<svg ${attrs}><path d="M2 6.5C5 5 8.5 5.5 12 7.5C15.5 5.5 19 5 22 6.5V18.5C19 17 15.5 17.5 12 19.5C8.5 17.5 5 17 2 18.5V6.5Z"/><path d="M12 7.5V19.5"/><path d="M5.5 10h3"/><path d="M15.5 10h3"/></svg>`,
    quran: `<svg ${attrs}><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/><path d="M12 7a2.5 2.5 0 1 0 2 4 2 2 0 1 1-2-4Z"/></svg>`,
    prayer: `<svg ${attrs}><path d="M12 3c-2.5 2.5-4 4.8-4 7h8c0-2.2-1.5-4.5-4-7Z"/><path d="M6 10v10h12V10"/><path d="M3 20h18"/><path d="M10 20v-4a2 2 0 0 1 4 0v4"/><path d="M12 2v1"/></svg>`,
    azkar: `<svg ${attrs}><path d="M14.5 4.5a6.5 6.5 0 1 0 5 10.5 5.5 5.5 0 1 1-5-10.5Z"/><path d="M17.5 5.5v2M16.5 6.5h2"/></svg>`,
    seerah: `<svg ${attrs}><path d="M12 2l2.2 4.5L19 7.3l-3.5 3.4.8 4.8L12 13.2 7.7 15.5l.8-4.8L5 7.3l4.8-.8L12 2Z"/><path d="M4 20h16"/></svg>`,
    library: `<svg ${attrs}><path d="M4 4h4v16H4z"/><path d="M10 4h4v16h-4z"/><path d="M16 5l4 1-2.5 14-4-1z"/></svg>`,
    audio: `<svg ${attrs}><path d="M3 14v-2a9 9 0 0 1 18 0v2"/><rect x="3" y="13" width="4" height="6" rx="1.5"/><rect x="17" y="13" width="4" height="6" rx="1.5"/></svg>`,
    settings: `<svg ${attrs}><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>`,
    more: `<svg ${attrs}><circle cx="12" cy="12" r="9"/><circle cx="8.5" cy="12" r="0.7" fill="currentColor"/><circle cx="12" cy="12" r="0.7" fill="currentColor"/><circle cx="15.5" cy="12" r="0.7" fill="currentColor"/></svg>`,
  };
  return map[name] || `<svg ${attrs}><circle cx="12" cy="12" r="9"/></svg>`;
}

/**
 * Clean, deterministic PHP-to-JS compiler for our views/*.php files
 */
function compilePhpToJs(phpSrc) {
  // Tokenize <?php ... ?>, <?= ... ?>, and raw HTML
  const tokens = [];
  let i = 0;
  const n = phpSrc.length;
  while (i < n) {
    const open = phpSrc.indexOf('<?', i);
    if (open === -1) {
      tokens.push({ type: 'html', val: phpSrc.slice(i) });
      break;
    }
    if (open > i) {
      tokens.push({ type: 'html', val: phpSrc.slice(i, open) });
    }
    if (phpSrc.startsWith('<?=', open)) {
      const close = findPhpClose(phpSrc, open + 3);
      tokens.push({ type: 'echo', val: phpSrc.slice(open + 3, close).trim() });
      i = close + 2;
    } else if (phpSrc.startsWith('<?php', open)) {
      const close = findPhpClose(phpSrc, open + 5);
      tokens.push({ type: 'code', val: phpSrc.slice(open + 5, close).trim() });
      i = close + 2;
    } else {
      tokens.push({ type: 'html', val: '<?' });
      i = open + 2;
    }
  }

  function findPhpClose(s, start) {
    let j = start;
    while (j < s.length) {
      if (s[j] === "'" || s[j] === '"') {
        const q = s[j++];
        while (j < s.length) {
          if (s[j] === '\\') { j += 2; continue; }
          if (s[j] === q) { j++; break; }
          j++;
        }
        continue;
      }
      if (s[j] === '?' && s[j + 1] === '>') return j;
      j++;
    }
    return s.length;
  }

  function convertExpr(raw) {
    // Convert PHP expression to valid JS expression
    let s = '';
    let k = 0;
    const m = raw.length;
    while (k < m) {
      const ch = raw[k];
      if (ch === "'" || ch === '"') {
        const q = ch;
        let lit = '';
        k++;
        while (k < m) {
          if (raw[k] === '\\') { lit += raw[k] + (raw[k + 1] || ''); k += 2; continue; }
          if (raw[k] === q) { k++; break; }
          lit += raw[k];
          k++;
        }
        s += q + lit + q;
        continue;
      }
      // Replace PHP '?: ' (Elvis operator) with '||'
      if (ch === '?' && raw[k + 1] === ':') {
        s += '||';
        k += 2;
        continue;
      }
      // Replace PHP '.' concatenation with '+' (outside decimals)
      if (ch === '.' && !(/\d/.test(raw[k - 1] || '') && /\d/.test(raw[k + 1] || ''))) {
        s += ' + ';
        k++;
        continue;
      }
      // Replace '=>' with ':'
      if (ch === '=' && raw[k + 1] === '>') {
        s += ':';
        k += 2;
        continue;
      }
      s += ch;
      k++;
    }

    // Handle PHP associative arrays: `[ 'a' : 1, ... ]` -> `{ 'a': 1, ... }`
    // Find bracket blocks containing ':' at their own nesting level
    s = convertAssocArrays(s);

    // Handle casts: (int)EXPR, (string)EXPR, (float)EXPR
    s = s
      .replace(/\(int\)\s*(\$[a-zA-Z0-9_]+(?:\[[^\]]+\])*)/g, 'Number($1)')
      .replace(/\(float\)\s*(\$[a-zA-Z0-9_]+(?:\[[^\]]+\])*)/g, 'Number($1)')
      .replace(/\(string\)\s*(\$[a-zA-Z0-9_]+(?:\[[^\]]+\])*)/g, 'String($1)')
      .replace(/@file_get_contents\([^)]*surahs114\.json[^)]*\)/g, '__surahs114Raw')
      .replace(/@file_get_contents\([^)]*names99\.json[^)]*\)/g, '__names99Raw')
      .replace(/require\s+__DIR__\s*[.+]\s*'[^']*hadith_fiqh_manasik\.php'/g, '__kbData')
      .replace(/\$_GET\[([^\]]+)\]/g, '__GET[$1]')
      .replace(/!empty\(([^)]+)\)/g, '!__empty($1)')
      .replace(/\bempty\(([^)]+)\)/g, '__empty($1)')
      .replace(/\bI18n::/g, 'I18n.')
      .replace(/\bRepository::/g, 'Repository.')
      .replace(/\bIcons::/g, 'Icons.')
      .replace(/\bAuth::/g, 'Auth.')
      .replace(/\bDatabase::/g, 'Database.')
      .replace(/\bENT_QUOTES\b/g, '3')
      .replace(/\bJSON_UNESCAPED_UNICODE\b/g, '0')
      .replace(/\bJSON_UNESCAPED_SLASHES\b/g, '0');

    return s;
  }

  function convertAssocArrays(str) {
    // Replace [...] that has ':' at depth 1 (not inside quotes or nested []) with {...}
    let out = '';
    const stack = [];
    let i = 0;
    while (i < str.length) {
      const ch = str[i];
      if (ch === "'" || ch === '"') {
        const q = ch;
        out += q;
        i++;
        while (i < str.length) {
          if (str[i] === '\\') { out += str[i] + (str[i + 1] || ''); i += 2; continue; }
          out += str[i];
          if (str[i] === q) { i++; break; }
          i++;
        }
        continue;
      }
      if (ch === '[') {
        // Look ahead to see if this [...] is an associative array literal
        const prevNonWs = out.trimEnd().slice(-1);
        const isIndexing = /[a-zA-Z0-9_$\]\)]/.test(prevNonWs) && !/\b(?:return|in|else|case)\b$/.test(out.trimEnd());
        if (!isIndexing) {
          const endIdx = findMatchingBracket(str, i);
          if (endIdx !== -1 && hasTopLevelColon(str.slice(i + 1, endIdx))) {
            const inner = convertAssocArrays(str.slice(i + 1, endIdx));
            out += '{' + inner + '}';
            i = endIdx + 1;
            continue;
          }
        }
      }
      out += ch;
      i++;
    }
    return out;
  }

  function findMatchingBracket(str, openIdx) {
    let depth = 0;
    let i = openIdx;
    while (i < str.length) {
      if (str[i] === "'" || str[i] === '"') {
        const q = str[i++];
        while (i < str.length) {
          if (str[i] === '\\') { i += 2; continue; }
          if (str[i] === q) { i++; break; }
          i++;
        }
        continue;
      }
      if (str[i] === '[') depth++;
      else if (str[i] === ']') { depth--; if (depth === 0) return i; }
      i++;
    }
    return -1;
  }

  function hasTopLevelColon(inner) {
    let depth = 0;
    let pDepth = 0;
    let i = 0;
    while (i < inner.length) {
      const ch = inner[i];
      if (ch === "'" || ch === '"') {
        const q = ch;
        i++;
        while (i < inner.length) {
          if (inner[i] === '\\') { i += 2; continue; }
          if (inner[i] === q) { i++; break; }
          i++;
        }
        continue;
      }
      if (ch === '[' || ch === '{') depth++;
      else if (ch === ']' || ch === '}') depth--;
      else if (ch === '(') pDepth++;
      else if (ch === ')') pDepth--;
      else if (ch === ':' && depth === 0 && pDepth === 0) {
        // Make sure it's not ternary '? ... :'
        // Actually in PHP ternary uses '? ... :', whereas we already replaced '=>' with ':'!
        // Still guard against '?' before ':' at depth 0
        const before = inner.slice(0, i);
        const qCount = (before.match(/\?/g) || []).length;
        const cCount = (before.match(/:/g) || []).length;
        if (qCount <= cCount) return true;
      }
      i++;
    }
    return false;
  }

  let js = 'let __out = "";\n';
  const declaredVars = new Set(['$lang', '$dir', '$page', '$user', '$dbConnected', '$isAdmin']);

  function splitStatements(code) {
    const stmts = [];
    let cur = '';
    let i = 0;
    let bDepth = 0;
    let pDepth = 0;
    while (i < code.length) {
      const ch = code[i];
      if (ch === "'" || ch === '"') {
        const q = ch; cur += q; i++;
        while (i < code.length) {
          if (code[i] === '\\') { cur += code[i] + (code[i + 1] || ''); i += 2; continue; }
          cur += code[i];
          if (code[i] === q) { i++; break; }
          i++;
        }
        continue;
      }
      if (code.startsWith('//', i)) {
        const nl = code.indexOf('\n', i);
        i = nl === -1 ? code.length : nl + 1;
        continue;
      }
      if (ch === '[' || ch === '{') {
        bDepth++;
      } else if (ch === ']' || ch === '}') {
        bDepth--;
        if (ch === '}' && bDepth === 0 && pDepth === 0) {
          cur += ch;
          if (cur.trim()) stmts.push({ text: cur.trim(), term: '}' });
          cur = '';
          i++;
          continue;
        }
      } else if (ch === '(') {
        pDepth++;
      } else if (ch === ')') {
        pDepth--;
      } else if (ch === ';' && bDepth === 0 && pDepth === 0) {
        if (cur.trim()) stmts.push({ text: cur.trim(), term: ';' });
        cur = '';
        i++;
        continue;
      } else if (
        ch === ':' &&
        code[i + 1] !== ':' &&
        code[i - 1] !== ':' &&
        code[i - 1] !== '?' &&
        bDepth === 0 &&
        pDepth === 0 &&
        /^(?:(?:if|elseif|foreach)\s*\([\s\S]+\)|else)\s*$/.test(cur.trim())
      ) {
        stmts.push({ text: cur.trim(), term: ':' });
        cur = '';
        i++;
        continue;
      }
      cur += ch;
      i++;
    }
    if (cur.trim()) stmts.push({ text: cur.trim(), term: ';' });
    return stmts;
  }

  for (const tok of tokens) {
    if (tok.type === 'html') {
      js += `__out += ${JSON.stringify(tok.val)};\n`;
      continue;
    }
    if (tok.type === 'echo') {
      js += `__out += (${convertExpr(tok.val)} ?? '');\n`;
      continue;
    }
    // code block
    const stmts = splitStatements(tok.val);
    for (const st of stmts) {
      let t = st.text;
      if (/^(?:use|declare|require_once)\b/.test(t)) continue;
      if (t === 'endforeach' || t === 'endif') { js += '}\n'; continue; }
      if (t === 'else') { js += '} else {\n'; continue; }

      if (st.term === '}' && /^if\s*\(/.test(t)) {
        const braceIdx = t.indexOf('{');
        const cond = t.slice(t.indexOf('(') + 1, t.lastIndexOf(')', braceIdx));
        const inner = t.slice(braceIdx + 1, -1).trim();
        js += `if (${convertExpr(cond)}) {\n`;
        for (const sub of splitStatements(inner)) {
          const sm = sub.text.match(/^(\$[a-zA-Z_][a-zA-Z0-9_]*)\s*=\s*([\s\S]+)$/);
          if (sm) js += `${sm[1]} = ${convertExpr(sm[2])};\n`;
          else js += `${convertExpr(sub.text)};\n`;
        }
        js += '}\n';
        continue;
      }
      const elseifMatch = t.match(/^elseif\s*\(([\s\S]+)\)$/);
      if (elseifMatch) {
        js += `} else if (${convertExpr(elseifMatch[1])}) {\n`;
        continue;
      }
      const ifMatch = t.match(/^if\s*\(([\s\S]+)\)$/);
      if (ifMatch) {
        js += `if (${convertExpr(ifMatch[1])}) {\n`;
        continue;
      }
      const feMatch = t.match(/^foreach\s*\(([\s\S]+?)\s+as\s+([\s\S]+)\)$/);
      if (feMatch) {
        const iterable = convertExpr(feMatch[1]);
        const target = feMatch[2].trim();
        if (target.includes('=>')) {
          const [kVar, vPart] = target.split('=>').map((x) => x.trim());
          js += `for (const [${kVar}, ${vPart}] of __entries(${iterable})) {\n`;
        } else {
          js += `for (const ${target} of (${iterable} || [])) {\n`;
        }
        continue;
      }

      // Assignment
      const assignMatch = t.match(/^(\$[a-zA-Z_][a-zA-Z0-9_]*)\s*=\s*([\s\S]+)$/);
      if (assignMatch) {
        const vName = assignMatch[1];
        const rhs = convertExpr(assignMatch[2]);
        if (!declaredVars.has(vName)) {
          declaredVars.add(vName);
          js += `let ${vName} = ${rhs};\n`;
        } else {
          js += `${vName} = ${rhs};\n`;
        }
        continue;
      }
      js += `${convertExpr(t)};\n`;
    }
  }
  js += 'return __out;';
  return js;
}

function renderWithNode(ctx) {
  const surahs114Raw = fs.readFileSync(path.join(ROOT, 'database/surahs114.json'), 'utf8');
  const names99Raw = fs.readFileSync(path.join(ROOT, 'database/names99.json'), 'utf8');

  const headerJs = compilePhpToJs(fs.readFileSync(path.join(ROOT, 'views/layout/header.php'), 'utf8'));
  const footerJs = compilePhpToJs(fs.readFileSync(path.join(ROOT, 'views/layout/footer.php'), 'utf8'));

  const viewFns = {};
  for (const p of PAGES) {
    const viewCode = fs.readFileSync(path.join(ROOT, 'views', `${p}.php`), 'utf8');
    viewFns[p] = compilePhpToJs(viewCode);
  }

  for (const lang of LANGS) {
    const dir = lang === 'ar' ? OUT : path.join(OUT, lang);
    ensureDir(dir);

    for (const page of PAGES) {
      const renderTemplate = (code, extraGet = {}) => {
        const sandbox = {
          __GET: { page, lang, ...extraGet },
          __surahs114Raw: surahs114Raw,
          __names99Raw: names99Raw,
          __kbData: ctx.kb,
          __DIR__: path.join(ROOT, 'views'),
          __entries: (x) => (Array.isArray(x) ? x.map((v, i) => [i, v]) : Object.entries(x || {})),
          __empty: (v) => v === undefined || v === null || v === false || v === '' || v === 0 || (Array.isArray(v) && v.length === 0),
          file_exists: () => false,
          $lang: lang,
          $dir: lang === 'ar' ? 'rtl' : 'ltr',
          $page: page,
          $user: null,
          $dbConnected: false,
          $isAdmin: false,
          I18n: {
            lang: () => lang,
            dir: () => (lang === 'ar' ? 'rtl' : 'ltr'),
            t: (k) => ctx.langs[lang][k] ?? ctx.langs.en[k] ?? k,
            all: () => ctx.langs[lang],
          },
          Repository: {
            getContentSources: () => ctx.repo.contentSources,
            getReciters: () => ctx.repo.reciters,
            getAzkarCategories: () => ctx.repo.azkarCategories,
            getAzkarItems: (cat) => cat ? ctx.repo.azkarItems.filter((x) => x.category_slug === cat) : ctx.repo.azkarItems,
            getSeerahSections: () => ctx.repo.seerahSections,
            getLibraryBooks: (cat, q) => ctx.repo.libraryBooks,
            getAudioTracks: () => ctx.repo.audioTracks,
          },
          Icons: { svg: iconsSvg },
          Auth: { user: () => null, isAdmin: () => false },
          Database: { isConnected: () => false },
          htmlspecialchars: (v) => String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;'),
          json_encode: (v) => JSON.stringify(v),
          json_decode: (s) => { try { return JSON.parse(s); } catch { return null; } },
          count: (a) => (Array.isArray(a) ? a.length : Object.keys(a || {}).length),
          array_slice: (a, start, len) => (a || []).slice(start, start + len),
          array_column: (a, col) => (a || []).map((r) => r?.[col]),
          implode: (sep, a) => (a || []).join(sep),
          mb_strtolower: (s) => String(s ?? '').toLowerCase(),
          nl2br: (s) => String(s ?? '').replace(/\n/g, '<br>\n'),
          in_array: (val, arr) => Array.isArray(arr) && arr.includes(val),
          date: (fmt) => {
            const d = new Date();
            if (fmt === 'H:i') return `${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}`;
            if (fmt === 'H:i:s') return `${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}:${String(d.getSeconds()).padStart(2, '0')}`;
            return d.toDateString();
          },
        };
        const fn = new vm.Script(`(function(){ ${code} })()`).runInNewContext(sandbox);
        return fn;
      };

      let html = '';
      if (page === 'tv') {
        html = renderTemplate(viewFns.tv);
      } else if (page === 'azkar') {
        // Render all azkar items for static filtering
        const origGet = ctx.repo.azkarItems;
        const header = renderTemplate(headerJs);
        const body = renderTemplate(viewFns.azkar, { category: '' });
        const footer = renderTemplate(footerJs);
        html = header + body + footer;
      } else if (page === 'community') {
        // Render all 3 community tabs cleanly so user can switch without server
        const header = renderTemplate(headerJs);
        const mosques = renderTemplate(viewFns.community, { tab: 'mosques' });
        const kids = renderTemplate(viewFns.community, { tab: 'kids' });
        const ramadan = renderTemplate(viewFns.community, { tab: 'ramadan' });
        const footer = renderTemplate(footerJs);
        // Combine by keeping mosques header + wrapping each tab panel
        html = header + combineCommunityTabs(mosques, kids, ramadan) + footer;
      } else {
        html = renderTemplate(headerJs) + renderTemplate(viewFns[page]) + renderTemplate(footerJs);
      }

      const file = `${page === 'home' ? 'index' : page}.html`;
      fs.writeFileSync(path.join(dir, file), postProcessHtml(html, lang, page), 'utf8');
    }
  }
}

function combineCommunityTabs(mosquesHtml, kidsHtml, ramadanHtml) {
  // Extract the inner tab content after </nav>/header banner
  const splitMarker = '<!-- TAB 1:';
  const s1 = mosquesHtml.indexOf('<!-- TAB 1:');
  const e1 = mosquesHtml.lastIndexOf('</section>');
  const s2 = kidsHtml.indexOf('<!-- TAB 2:');
  const e2 = kidsHtml.lastIndexOf('</section>');
  const s3 = ramadanHtml.indexOf('<!-- TAB 3:');
  const e3 = ramadanHtml.lastIndexOf('</section>');
  if (s1 === -1 || s2 === -1 || s3 === -1) return mosquesHtml;

  const banner = mosquesHtml.slice(0, s1);
  const t1 = `<div id="comm-panel-mosques" class="comm-panel">${mosquesHtml.slice(s1, e1)}</div>`;
  const t2 = `<div id="comm-panel-kids" class="comm-panel hidden">${kidsHtml.slice(s2, e2)}</div>`;
  const t3 = `<div id="comm-panel-ramadan" class="comm-panel hidden">${ramadanHtml.slice(s3, e3)}</div>`;
  const script = `
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const tab = new URLSearchParams(location.search).get('tab') || 'mosques';
    document.querySelectorAll('.comm-panel').forEach(p => p.classList.add('hidden'));
    const active = document.getElementById('comm-panel-' + tab) || document.getElementById('comm-panel-mosques');
    if (active) active.classList.remove('hidden');
  });
  </script></section>`;
  return banner + t1 + t2 + t3 + script;
}

function postProcessHtml(html, lang, page) {
  const prefix = lang === 'ar' ? './' : '../';
  // Replace CDN Tailwind + inline config with compiled local CSS
  html = html.replace(/<script src="https:\/\/cdn\.tailwindcss\.com"><\/script>/g,
    `<link rel="stylesheet" href="${prefix}assets/css/tailwind.mobile.css">`);
  html = html.replace(/tailwind\.config\s*=\s*\{[\s\S]*?\n\s*\};/g, '');
  // Replace CDN Lucide with local lucide.min.js
  html = html.replace(/<script src="https:\/\/unpkg\.com\/lucide@latest"><\/script>/g,
    `<script src="${prefix}assets/js/lucide.min.js"></script>`);
  // Fix relative ./assets/ and ./sw.js paths for /fr/ and /en/ subfolders
  if (lang !== 'ar') {
    html = html.replace(/(href|src)="\.\/assets\//g, `$1="${prefix}assets/`);
    html = html.replace(/href="\.\/api\/index\.php\?route=manifest"/g, `href="${prefix}manifest.webmanifest"`);
  } else {
    html = html.replace(/href="\.\/api\/index\.php\?route=manifest"/g, `href="./manifest.webmanifest"`);
  }

  // Rewrite ?page=X&lang=Y language switcher links
  html = html.replace(/href="\?page=([a-z]+)(?:&amp;|&)lang=(ar|fr|en)"/g, (_, pg, targetLang) => {
    const file = (pg === 'home' ? 'index' : pg) + '.html';
    if (targetLang === 'ar') return `href="${lang === 'ar' ? './' : '../'}${file}"`;
    return `href="${lang === 'ar' ? `./${targetLang}/` : `../${targetLang}/`}${file}"`;
  });

  // Rewrite ?page=X&tab=Y or ?page=X&category=Y or ?page=X
  html = html.replace(/href="\?page=([a-z]+)(?:&amp;|&)([^"]+)"/g, (_, pg, qs) => {
    const file = (pg === 'home' ? 'index' : pg) + '.html';
    return `href="./${file}?${qs.replace(/&amp;/g, '&')}"`;
  });
  html = html.replace(/href="\?page=([a-z]+)"/g, (_, pg) => {
    if (pg === 'admin') return `href="./index.html"`; // hide admin portal in mobile app
    const file = (pg === 'home' ? 'index' : pg) + '.html';
    return `href="./${file}"`;
  });

  // Remove admin footer link inside mobile app
  html = html.replace(/<a href="\.\/index\.html"[^>]*>\s*<i data-lucide="lock"[\s\S]*?<\/a>/g, '');

  // Inject Capacitor native script & client-side query param tab/category initializer
  const extraInit = `
  <script src="${prefix}capacitor.js"></script>
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const params = new URLSearchParams(location.search);
    const tab = params.get('tab');
    if (tab && window.ToolsHub && ToolsHub.tab) ToolsHub.tab(tab);
    if (tab && window.NoorAcademy && NoorAcademy.tab) NoorAcademy.tab(tab);
    const cat = params.get('category') || (document.querySelectorAll('[data-azkar-cat]').length ? 'morning' : null);
    if (cat && document.querySelectorAll('[data-azkar-cat]').length) {
      document.querySelectorAll('[data-azkar-cat]').forEach(el => {
        el.classList.toggle('hidden', el.dataset.azkarCat !== cat);
      });
    }
  });
  </script>`;
  html = html.replace('</body>', `${extraInit}\n</body>`);

  // Ensure azkar cards have data-azkar-cat for static filtering
  if (page === 'azkar') {
    html = html.replace(/<a href="\.\/azkar\.html\?category=([^"]+)"/g, '<a href="./azkar.html?category=$1"');
  }
  return html;
}

function build() {
  console.log('Building NOOR Mobile Bundle (mobile-www/)...');
  fs.rmSync(OUT, { recursive: true, force: true });
  ensureDir(OUT);

  // 1. Copy assets, database JSONs, manifest, sw.js
  copyDirSync(path.join(ROOT, 'assets'), path.join(OUT, 'assets'));
  ensureDir(path.join(OUT, 'database'));
  for (const jf of ['surahs114.json', 'names99.json']) {
    fs.copyFileSync(path.join(ROOT, 'database', jf), path.join(OUT, 'database', jf));
  }
  fs.copyFileSync(path.join(ROOT, 'manifest.webmanifest'), path.join(OUT, 'manifest.webmanifest'));
  fs.copyFileSync(path.join(ROOT, 'sw.js'), path.join(OUT, 'sw.js'));

  // 2. Copy local Lucide UMD bundle
  const lucideUmd = path.join(ROOT, 'node_modules', 'lucide', 'dist', 'umd', 'lucide.min.js');
  if (fs.existsSync(lucideUmd)) {
    fs.copyFileSync(lucideUmd, path.join(OUT, 'assets', 'js', 'lucide.min.js'));
  }

  // 3. Compile local Tailwind CSS
  console.log('Compiling Tailwind CSS...');
  execSync('npx tailwindcss -i ./assets/css/tailwind-input.css -o ./mobile-www/assets/css/tailwind.mobile.css --minify', {
    cwd: ROOT,
    stdio: 'inherit'
  });

  // 4. Render HTML pages
  if (hasPhpCli()) {
    console.log('Rendering pages via PHP CLI...');
    execSync('php scripts/render-static.php', { cwd: ROOT, stdio: 'inherit' });
    for (const lang of LANGS) {
      const dir = lang === 'ar' ? OUT : path.join(OUT, lang);
      for (const page of PAGES) {
        const file = `${page === 'home' ? 'index' : page}.html`;
        const full = path.join(dir, file);
        const raw = fs.readFileSync(full, 'utf8');
        fs.writeFileSync(full, postProcessHtml(raw, lang, page), 'utf8');
      }
    }
  } else {
    console.log('PHP CLI not found in PATH — rendering pages via Node.js compiler...');
    const ctx = loadAppContext();
    renderWithNode(ctx);
  }

  console.log('Mobile bundle built successfully at:', OUT);
}

build();
