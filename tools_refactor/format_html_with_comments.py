#!/usr/bin/env python3
"""
Pretty-format an HTML file and add helpful comments to head/body sections.

Usage:
  python3 tools_refactor/format_html_with_comments.py main.html
"""
import re, sys
from pathlib import Path

SELF_CLOSE = set(['meta','link','img','br','hr','input','source','path'])

def pretty_format(html: str) -> str:
    # Add comments
    html = re.sub(r"<head>\s*", "<head>\n    <!-- Head: metadata, SEO and stylesheets -->\n", html, flags=re.IGNORECASE)
    html = re.sub(r"<body>\s*", "<body>\n    <!-- Main Content -->\n", html, flags=re.IGNORECASE)
    html = re.sub(r"(<div[^>]*\bid=\"root\"[^>]*>)", r"<!-- App Root start -->\n\\1", html, flags=re.IGNORECASE)
    html = re.sub(r"(</div>)(\s*</body>)", r"</div>\n<!-- App Root end -->\n\\2", html, flags=re.IGNORECASE)
    # Split tags to lines
    html = html.replace('><', '>\n<')
    lines = html.splitlines()
    out=[]; indent=0
    for line in lines:
        s=line.strip()
        if not s:
            out.append('')
            continue
        is_close = bool(re.match(r"</([a-zA-Z0-9:-]+)>", s))
        open_m = re.match(r"<([a-zA-Z0-9:-]+)\b", s)
        tag = open_m.group(1).lower() if open_m else ''
        self_close = s.endswith('/>') or tag in SELF_CLOSE
        if is_close:
            indent = max(0, indent-1)
        out.append('    '*indent + s)
        if open_m and (not self_close) and (not re.search(r"</"+re.escape(tag)+r">", s)):
            indent += 1
    return '\n'.join(out) + '\n'

def main():
    if len(sys.argv) < 2:
        print('Usage: format_html_with_comments.py <html_file>')
        sys.exit(1)
    p = Path(sys.argv[1])
    html = p.read_text(encoding='utf-8')
    p.write_text(pretty_format(html), encoding='utf-8')
    print('formatted=1')

if __name__ == '__main__':
    main()
