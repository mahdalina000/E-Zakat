#!/usr/bin/env python3
"""
Generate audio bacaan niat zakat menggunakan ElevenLabs.

Tiap kartu niat di halaman /panduan mendapat satu MP3 berisi bacaan Arab
+ arti Indonesia. Hasil disimpan sebagai MP3 statis di public/audio/niat/nNN.mp3.

Pemakaian:
    python generate_niat_audio.py --api-key <KEY>
    python generate_niat_audio.py --api-key <KEY> --voice <VOICE_ID> --output-dir public/audio/niat
"""

import argparse
import requests
from pathlib import Path

# Daftar niat — harus sinkron dgn urutan kartu di resources/views/panduan.blade.php
NIATS = [
    ("نويت أن أخرج زكاة الفطر عن نفسي فرضا لله تعالى",
     "Aku berniat mengeluarkan zakat fitrah untuk diriku sendiri, fardu karena Allah Ta'ala."),
    ("نويت أن أخرج زكاة الفطر عني وعن جميع من تلزمني نفقاتهم فرضا لله تعالى",
     "Aku berniat mengeluarkan zakat fitrah untuk diriku dan seluruh orang yang menjadi tanggungan nafkahku, fardu karena Allah Ta'ala."),
    ("نويت أن أخرج زكاة مالي فرضا لله تعالى",
     "Aku berniat mengeluarkan zakat harta kekayaanku, fardu karena Allah Ta'ala."),
    ("نويت أن أخرج زكاة دخلي فرضا لله تعالى",
     "Aku berniat mengeluarkan zakat penghasilanku, fardu karena Allah Ta'ala."),
    ("نويت أن أخرج زكاة تجارتي فرضا لله تعالى",
     "Aku berniat mengeluarkan zakat perniagaan (dagang)ku, fardu karena Allah Ta'ala."),
    ("نويت أن أخرج زكاة زرعي فرضا لله تعالى",
     "Aku berniat mengeluarkan zakat hasil pertanianku, fardu karena Allah Ta'ala."),
    ("نويت أن أخرج الفدية عن ترك الصيام فرضا لله تعالى",
     "Aku berniat mengeluarkan fidyah karena meninggalkan puasa, karena Allah Ta'ala."),
]

VOICE_ID_DEFAULT = "21m00Tcm4TlvDq8ikWm"  # sama seperti pemakaian hadis


def generate_one(api_key, voice_id, arab, indo, out_path: Path):
    text = f"{arab}. Artinya: {indo}"
    url = f"https://api.elevenlabs.io/v1/text-to-speech/{voice_id}"
    headers = {
        "Accept": "audio/mpeg",
        "Content-Type": "application/json",
        "xi-api-key": api_key,
    }
    payload = {
        "text": text,
        "model_id": "eleven_multilingual_v2",
        "voice_settings": {"stability": 0.5, "similarity_boost": 0.75},
    }
    r = requests.post(url, headers=headers, json=payload, timeout=120)
    if r.status_code != 200:
        raise RuntimeError(f"ElevenLabs HTTP {r.status_code}: {r.text[:200]}")
    out_path.write_bytes(r.content)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--api-key", required=True, help="ElevenLabs API key")
    ap.add_argument("--voice", default=VOICE_ID_DEFAULT, help="Voice ID")
    ap.add_argument("--output-dir", default="public/audio/niat", help="Folder output MP3")
    args = ap.parse_args()

    out_dir = Path(args.output_dir)
    out_dir.mkdir(parents=True, exist_ok=True)

    print(f"Menyiapkan {len(NIATS)} bacaan niat -> {out_dir.resolve()}")
    for i, (arab, indo) in enumerate(NIATS, start=1):
        fname = f"n{i:02d}.mp3"
        out_path = out_dir / fname
        generate_one(args.api_key, args.voice, arab, indo, out_path)
        print(f"  OK {fname} ({out_path.stat().st_size} bytes)")

    print("\nSelesai. Semua MP3 tersimpan. Jalankan 'php artisan view:cache' bila perlu.")


if __name__ == "__main__":
    main()
