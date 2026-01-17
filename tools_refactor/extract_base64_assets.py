#!/usr/bin/env python3
"""
Extract base64-embedded assets from an HTML file and replace them with file references.

Features:
- Extract images: data:image/*;base64,... into assets/images/img_<sha1>.<ext>
- Extract fonts: data:font/woff2;base64,... into assets/fonts/font_<sha1>.woff2
- Extract favicon: link[rel~="icon"] data:image/x-icon;base64,... into assets/images/favicon_<sha1>.ico

Usage:
  python3 tools_refactor/extract_base64_assets.py base.html

Idempotent: uses SHA-1 names, so reruns won't duplicate files.
"""
import re, sys, base64, hashlib
from pathlib import Path

IMG_EXT = {
    'image/jpeg': '.jpg',
    'image/jpg': '.jpg',
    'image/png': '.png',
    'image/gif': '.gif',
    'image/webp': '.webp',
    'image/svg+xml': '.svg',
    'image/x-icon': '.ico',
}

def decode_to_file(b64: str, out_dir: Path, prefix: str, ext: str) -> str:
    b64_clean = re.sub(r"\s+", "", b64)
    data = base64.b64decode(b64_clean)
    sha = hashlib.sha1(data).hexdigest()
    name = f"{prefix}_{sha}{ext}"
    out_path = out_dir / name
    out_path.parent.mkdir(parents=True, exist_ok=True)
    if not out_path.exists():
        out_path.write_bytes(data)
    return str(out_path).replace('\\','/')

def extract_images(html: str, root: Path):
    images_dir = root / 'assets/images'
    matches = []
    # url(...) patterns
    p1 = re.compile(r"url\((?P<q>['\"]?)(?P<datauri>data:(?P<mime>image\/[a-zA-Z0-9+.-]+);base64,(?P<b64>[^)'\"]+))(?P=q)\)", re.IGNORECASE)
    # src/href attributes
    p2 = re.compile(r"(src|href)=(?P<q>['\"]) (?P<datauri>data:(?P<mime>image\/[a-zA-Z0-9+.-]+);base64,(?P<b64>[^\"]+)) (?P=q)".replace(' ', ''), re.IGNORECASE)
    for pat in (p1, p2):
        for m in pat.finditer(html):
            matches.append((m.start('datauri'), m.end('datauri'), m.group('mime'), m.group('b64')))
    # generic quoted attributes
    p3 = re.compile(r"(?P<q>['\"]) (?P<datauri>data:(?P<mime>image\/[a-zA-Z0-9+.-]+);base64,(?P<b64>[A-Za-z0-9+/=\r\n]+?)) (?P=q)".replace(' ', ''), re.IGNORECASE)
    for m in p3.finditer(html):
        matches.append((m.start('datauri'), m.end('datauri'), m.group('mime'), m.group('b64')))
    matches = sorted(matches, key=lambda x: x[0])
    non_overlap = []
    last = -1
    for s,e,mime,b64 in matches:
        if s >= last:
            non_overlap.append((s,e,mime,b64)); last = e
    html_list = list(html)
    count=0
    for s,e,mime,b64 in reversed(non_overlap):
        ext = IMG_EXT.get(mime.lower(), '.bin')
        path = decode_to_file(b64, images_dir, 'img', ext)
        html_list[s:e] = list(path)
        count += 1
    return ''.join(html_list), count

def extract_fonts(html: str, root: Path):
    fonts_dir = root / 'assets/fonts'
    pat = re.compile(r"(?P<prefix>url\((?P<q>['\"]?) )(?P<datauri>data:(?P<mime>font\/woff2);base64,(?P<b64>[A-Za-z0-9+\/\n\r=]+?))( (?P=q)\))".replace(' ',''), re.IGNORECASE)
    repls = []
    for m in pat.finditer(html):
        path = decode_to_file(m.group('b64'), fonts_dir, 'font', '.woff2')
        repls.append((m.start('datauri'), m.end('datauri'), path))
    if not repls:
        return html, 0
    html_list = list(html)
    for s,e,path in reversed(repls):
        html_list[s:e] = list(path)
    return ''.join(html_list), len(repls)

def extract_favicon(html: str, root: Path):
    images_dir = root / 'assets/images'
    pat = re.compile(r"href=(?P<q>['\"]?) (?P<datauri>data:(?P<mime>image/x-icon);base64,(?P<b64>[A-Za-z0-9+/=\r\n]+)) (?P=q)".replace(' ',''), re.IGNORECASE)
    repls = []
    for m in pat.finditer(html):
        path = decode_to_file(m.group('b64'), images_dir, 'favicon', '.ico')
        repls.append((m.start('datauri'), m.end('datauri'), path))
    if not repls:
        return html, 0
    html_list = list(html)
    for s,e,path in reversed(repls):
        html_list[s:e] = list(path)
    return ''.join(html_list), len(repls)

def main():
    if len(sys.argv) < 2:
        print('Usage: extract_base64_assets.py <html_file>')
        sys.exit(1)
    html_file = Path(sys.argv[1])
    html = html_file.read_text(encoding='utf-8')
    root = Path('.')
    html, c_img = extract_images(html, root)
    html, c_font = extract_fonts(html, root)
    html, c_fav = extract_favicon(html, root)
    html_file.write_text(html, encoding='utf-8')
    print(f'images={c_img} fonts={c_font} favicons={c_fav}')

if __name__ == '__main__':
    main()
