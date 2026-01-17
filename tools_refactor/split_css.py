#!/usr/bin/env python3
"""
Split a CSS file into base.css (fonts, variables), layout.css (global/layout), and components.css.

Usage:
  python3 tools_refactor/split_css.py assets/styles.css assets/css/
"""
import re, sys
from pathlib import Path

def remove_lovable_badge(css: str) -> str:
    return re.sub(r"#lovable-badge[\s\S]*?}\s*", "", css)

def main():
    if len(sys.argv) < 3:
        print('Usage: split_css.py <input_css> <out_dir>')
        sys.exit(1)
    css_in = Path(sys.argv[1])
    out_dir = Path(sys.argv[2])
    css = css_in.read_text(encoding='utf-8') if css_in.exists() else ''
    css = remove_lovable_badge(css)
    base_parts=[]; layout_parts=[]; comp_parts=[]
    # @font-face
    for m in re.findall(r"@font-face\s*\{[\s\S]*?\}", css, re.IGNORECASE):
        base_parts.append(m)
    css = re.sub(r"@font-face\s*\{[\s\S]*?\}", "", css, flags=re.IGNORECASE)
    # :root
    for m in re.findall(r":root\s*\{[\s\S]*?\}", css, re.IGNORECASE):
        base_parts.append(m)
    css = re.sub(r":root\s*\{[\s\S]*?\}", "", css, flags=re.IGNORECASE)
    # Remaining blocks
    for block in re.findall(r"([^{]+\{[\s\S]*?\})", css):
        selector = block.split('{',1)[0].strip().lower()
        if any(k in selector for k in ['body','html','header','footer','.container','.min-h-screen','.bg-','.flex','.grid']):
            layout_parts.append(block)
        else:
            comp_parts.append(block)
    out_dir.mkdir(parents=True, exist_ok=True)
    (out_dir/'base.css').write_text('\n\n'.join(base_parts).strip()+"\n", encoding='utf-8')
    (out_dir/'layout.css').write_text('\n\n'.join(layout_parts).strip()+"\n", encoding='utf-8')
    (out_dir/'components.css').write_text('\n\n'.join(comp_parts).strip()+"\n", encoding='utf-8')
    print('written:', [str(p) for p in (out_dir/'base.css', out_dir/'layout.css', out_dir/'components.css')])

if __name__ == '__main__':
    main()
