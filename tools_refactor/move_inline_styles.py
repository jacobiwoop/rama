#!/usr/bin/env python3
"""
Extract all <style>...</style> blocks into a single CSS file and link it from the HTML.

Usage:
  python3 tools_refactor/move_inline_styles.py base.html assets/styles.css
"""
import re, sys
from pathlib import Path

def main():
    if len(sys.argv) < 3:
        print('Usage: move_inline_styles.py <html_file> <css_out_path>')
        sys.exit(1)
    html_path = Path(sys.argv[1])
    css_path = Path(sys.argv[2])
    html = html_path.read_text(encoding='utf-8')
    style_re = re.compile(r"<style(?:[^>]*)>([\s\S]*?)</style>", re.IGNORECASE)
    styles = style_re.findall(html)
    combined_css = '\n\n/* ---- extracted style block separator ---- */\n\n'.join(s.strip() for s in styles if s.strip())
    css_path.parent.mkdir(parents=True, exist_ok=True)
    css_path.write_text(combined_css, encoding='utf-8')
    html_no_styles = style_re.sub('', html)
    link_tag = f'<link rel="stylesheet" href="{css_path.as_posix()}">'
    m_body = re.search(r"<body\b", html_no_styles, re.IGNORECASE)
    insert_pos = m_body.start() if m_body else 0
    new_html = html_no_styles[:insert_pos] + link_tag + html_no_styles[insert_pos:]
    html_path.write_text(new_html, encoding='utf-8')
    print(f'extracted_styles={len(styles)} -> {css_path.as_posix()}')

if __name__ == '__main__':
    main()
