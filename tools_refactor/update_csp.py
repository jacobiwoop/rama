#!/usr/bin/env python3
"""
Update/insert meta Content-Security-Policy to allow external stylesheets (and inline if needed).

Usage:
  python3 tools_refactor/update_csp.py base.html
"""
import re, sys
from pathlib import Path

def upsert_directive(csp: str, name: str, value: str) -> str:
    if not csp:
        return f"{name} {value};"
    parts = [s.strip() for s in csp.split(';') if s.strip()]
    names = [p.split()[0] for p in parts]
    if name in names:
        parts = [(name + ' ' + value) if p.split()[0]==name else p for p in parts]
    else:
        parts.append(name + ' ' + value)
    return '; '.join(parts) + ';'

def main():
    if len(sys.argv) < 2:
        print('Usage: update_csp.py <html_file>')
        sys.exit(1)
    html_path = Path(sys.argv[1])
    html = html_path.read_text(encoding='utf-8')
    m = re.search(r"(<meta[^>]*http-equiv=content-security-policy[^>]*content=\")([^\"]*)(\"[^>]*>)", html, re.IGNORECASE)
    if m:
        csp = m.group(2)
        start, end = m.start(2), m.end(2)
    else:
        csp = ''
        # Insert a new meta if missing (after charset)
        m_charset = re.search(r"<meta[^>]*charset[^>]*>", html, re.IGNORECASE)
        insert_pos = m_charset.end() if m_charset else 0
        meta_placeholder = '<meta http-equiv=content-security-policy content="">'
        html = html[:insert_pos] + meta_placeholder + html[insert_pos:]
        m = re.search(r"(<meta[^>]*http-equiv=content-security-policy[^>]*content=\")([^\"]*)(\"[^>]*>)", html, re.IGNORECASE)
        start, end = m.start(2), m.end(2)
    csp = upsert_directive(csp, 'style-src', "'self' 'unsafe-inline'")
    csp = upsert_directive(csp, 'style-src-elem', "'self' 'unsafe-inline'")
    new_html = html[:start] + csp + html[end:]
    html_path.write_text(new_html, encoding='utf-8')
    print('csp_updated=1', csp)

if __name__ == '__main__':
    main()
