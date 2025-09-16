import csv
import requests

BASE = "https://wolnelektury.pl/api/books/"
OUT = "wolne_lektury_books.csv"

resp = requests.get(BASE, timeout=60)
resp.raise_for_status()
books = resp.json()

rows = []
for i, b in enumerate(books):
    if i >= 2000:
        break
    detail = requests.get(b["href"], timeout=60).json()
    title = detail.get("title", "").strip()
    authors = [a["name"] for a in detail.get("authors", [])]
    autor = "; ".join(authors)
    year = ""
    if title and autor:
        rows.append([title, autor, year])
    print(f"Parsed {i + 1} book: {title}")

with open(OUT, "w", newline="", encoding="utf-8") as f:
    w = csv.writer(f)
    w.writerow(["title", "autor", "year"])
    w.writerows(rows)

print(f"Saved {len(rows)} Polish books → {OUT}")
