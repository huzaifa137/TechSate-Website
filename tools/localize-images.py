#!/usr/bin/env python3
"""
Self-host the Unsplash photos used by the site.

Run once from the site root, on a machine with internet:
    pip install pillow
    python tools/localize-images.py

It downloads every images.unsplash.com photo referenced in the HTML files, converts it to
optimised WebP in assets/img/photos/, and rewrites the HTML to use the local copies.
To use your own photos instead: put them in assets/img/photos/ and replace the src in the HTML.
"""
import re, sys, io, os, glob, urllib.request
from pathlib import Path
try:
    from PIL import Image
except ImportError:
    sys.exit("Please run: pip install pillow")

ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / "assets" / "img" / "photos"
OUT.mkdir(parents=True, exist_ok=True)
pat = re.compile(r'https://images\.unsplash\.com/photo-([\w-]+)\?[^"\')\s]*?w=(\d+)[^"\')\s]*')
cache = {}

def fetch(url, pid, w):
    name = f"{pid}-{w}.webp"
    dest = OUT / name
    if dest.exists():
        return name
    try:
        req = urllib.request.Request(url, headers={"User-Agent": "Mozilla/5.0"})
        data = urllib.request.urlopen(req, timeout=30).read()
        im = Image.open(io.BytesIO(data)).convert("RGB")
        if im.width > w:
            im = im.resize((w, int(im.height * w / im.width)), Image.LANCZOS)
        im.save(dest, "WEBP", quality=78, method=6)
        print("saved", name, f"{dest.stat().st_size//1024} KB")
        return name
    except Exception as e:
        print("FAILED", pid, e)
        return None

changed = 0
for f in glob.glob(str(ROOT / "**" / "*.html"), recursive=True):
    p = Path(f)
    txt = p.read_text(encoding="utf-8")
    depth = len(p.relative_to(ROOT).parts) - 1
    prefix = "../" * depth

    def rep(m):
        key = (m.group(1), m.group(2))
        if key not in cache:
            cache[key] = fetch(m.group(0), m.group(1), int(m.group(2)))
        return f"{prefix}assets/img/photos/{cache[key]}" if cache[key] else m.group(0)

    new = pat.sub(rep, txt)
    if new != txt:
        p.write_text(new, encoding="utf-8")
        changed += 1
print(f"Done. Updated {changed} pages. Photos are in assets/img/photos/")
