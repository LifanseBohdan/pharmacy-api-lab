import sys
from typing import Any

import requests

BASE_URL = "http://127.0.0.1:8000"


def print_medicines_table(medicines: list[dict[str, Any]]) -> None:
    """Print a formatted table of medicines."""
    if not medicines:
        print("Препаратів не знайдено.")
        return

    header = (
        f"{'ID':<4} {'Назва':<24} {'Категорія':<18} "
        f"{'Виробник':<18} {'Ціна (грн)':>10} {'Залишок':>8} {'Рецепт':>8}"
    )
    print("=" * len(header))
    print(header)
    print("-" * len(header))

    for item in medicines:
        prescription = "Так" if item.get("requires_prescription") else "Ні"
        print(
            f"{item.get('id', ''):<4} "
            f"{str(item.get('name', '')):<24} "
            f"{str(item.get('category', '')):<18} "
            f"{str(item.get('manufacturer', '')):<18} "
            f"{float(item.get('price', 0)):>10.2f} "
            f"{int(item.get('stock_quantity', 0)):>8} "
            f"{prescription:>8}"
        )

    print("=" * len(header))


def print_medicine_details(medicine: dict[str, Any]) -> None:
    """Print detailed information about a single medicine."""
    prescription = "Потрібен" if medicine.get("requires_prescription") else "Без рецепта"
    print("\n--- Деталі препарату ---")
    print(f"ID:            {medicine.get('id')}")
    print(f"Назва:         {medicine.get('name')}")
    print(f"Категорія:     {medicine.get('category')}")
    print(f"Виробник:      {medicine.get('manufacturer')}")
    print(f"Ціна:          {float(medicine.get('price', 0)):.2f} грн")
    print(f"На складі:     {medicine.get('stock_quantity')} шт.")
    print(f"Рецепт:        {prescription}")
    print("------------------------")


def fetch_json(url: str, params: dict[str, str] | None = None) -> dict[str, Any]:
    """Perform a GET request and return parsed JSON."""
    response = requests.get(url, params=params, timeout=5)
    response.raise_for_status()
    return response.json()


def main() -> None:
    if hasattr(sys.stdout, "reconfigure"):
        sys.stdout.reconfigure(encoding="utf-8")

    try:
        print("Список усіх препаратів:")
        all_medicines = fetch_json(f"{BASE_URL}/api/medicines")
        print_medicines_table(all_medicines.get("data", []))

        medicine_id = 3
        print(f"\nЗапит деталей препарату з ID={medicine_id}:")
        details = fetch_json(f"{BASE_URL}/api/medicines/{medicine_id}")
        print_medicine_details(details.get("data", {}))

    except requests.exceptions.ConnectionError:
        print(f"Помилка підключення: переконайтеся, що сервер запущено на {BASE_URL}")
        sys.exit(1)
    except requests.exceptions.HTTPError as exc:
        print(f"HTTP помилка: {exc}")
        sys.exit(1)


if __name__ == "__main__":
    main()
