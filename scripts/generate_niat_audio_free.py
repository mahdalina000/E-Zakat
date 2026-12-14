#!/usr/bin/env python3
"""
Satu-kali pembuat MP3 bacaan Arab untuk kartu niat /panduan
menggunakan endpoint TTS Google (gratis, tanpa API key).

Hasil disimpan sebagai MP3 statis di public/audio/niat/nNN.mp3.
Setelah file ada, situs hanya memutar file statis ini (tidak bergantung endpoint).
"""

import time
import urllib.parse
import urllib.request
from pathlib import Path

NIATS_AR = [
    "نويت أن أخرج زكاة الفطر عن نفسي فرضا لله تعالى",
    "نويت أن أخرج زكاة الفطر عني وعن جميع من تلزمني نفقاتهم فرضا لله تعالى",
    "نويت أن أخرج زكاة مالي فرضا لله تعالى",
    "نويت أن أخرج زكاة دخلي فرضا لله تعالى",
    "نويت أن أخرج زكاة تجارتي فرضا لله تعالى",
    "نويت أن أخرج زكاة زرعي فرضا لله تعالى",
    "نويت أن أخرج الفدية عن ترك الصيام فرضا لله تعالى",
]

OUT_DIR = Path("public/audio/niat")


def fetch_mp3(text: str) -> bytes:
    q = urllib.parse.quote(text)
    url = f"https://translate.google.com/translate_tts?ie=UTF-8&client=tw-ob&tl=ar&q={q}"
    req = urllib.request.Request(url, headers={
        "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120.0 Safari/537.36",
        "Referer": "https://translate.google.com/",
    })
    with urllib.request.urlopen(req, timeout=30) as r:
        return r.read()


def main():
    OUT_DIR.mkdir(parents=True, exist_ok=True)
    for i, arab in enumerate(NIATS_AR, start=1):
        fname = f"n{i:02d}.mp3"
        out = OUT_DIR / fname
        data = fetch_mp3(arab)
        out.write_bytes(data)
        print(f"  OK {fname} ({len(data)} bytes)")
        time.sleep(0.5)
    print("Selesai.")


if __name__ == "__main__":
    main()
