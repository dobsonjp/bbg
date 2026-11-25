# Partner provider APIs

Both APIs run locally in Docker. From inside the `app` container they're reachable at the base URLs in `.env`. From your machine they're at `http://localhost:8101` (Provider A) and `http://localhost:8102` (Provider B).

Like most partner documentation, these docs are written by the partner, not us.

## Provider A

**Base URL:** `PROVIDER_A_BASE_URL`

**Authentication:** send the key in an `X-Api-Key` header.

### `GET /v1/deals?postcode={postcode}`

Returns every deal available at the postcode.

```json
{
    "deals": [
        {
            "ref": "NIM-FF900-18",
            "isp": "Nimbus Fibre",
            "name": "Full Fibre 900",
            "download": "900Mbps",
            "upload": "110Mbps",
            "contract": "18m",
            "monthly": "32.99",
            "setup": "0.00",
            "promo": {
                "monthly": "24.99",
                "months": 6
            }
        }
    ]
}
```

| Field | Description |
|---|---|
| `ref` | Our reference for the deal |
| `isp` | The broadband provider selling the deal |
| `name` | Product name |
| `download` | Download speed, for example `900Mbps` |
| `upload` | Upload speed, for example `110Mbps` |
| `contract` | Minimum contract length, for example `18m` |
| `monthly` | Standard monthly price in pounds |
| `setup` | One-off set-up cost in pounds |
| `promo` | Introductory monthly price in pounds and how many months it lasts, or `null` when there's no promotion |

| Status | Meaning |
|---|---|
| `200` | Success |
| `400` | No postcode was sent |
| `401` | Missing or invalid API key |
| `404` | Postcode not recognised |

## Provider B

**Base URL:** `PROVIDER_B_BASE_URL`

**Authentication:** send the key as a bearer token in the `Authorization` header.

### `GET /v2/postcodes/{postcode}/packages?page={page}`

Returns the packages available at the postcode, a page at a time. `postcode` is the full postcode, for example `SW1A1AA`. `page` starts at 1.

```json
{
    "data": [
        {
            "id": "pb_51ab77",
            "provider": {
                "name": "Wren Telecom"
            },
            "title": "Fibre 36",
            "speed": {
                "down": { "value": 36, "unit": "Mbps" },
                "up": { "value": 10, "unit": "Mbps" }
            },
            "term_months": 18,
            "setup_cost_pence": 2999,
            "pricing": [
                { "from_month": 1, "to_month": 18, "pence": 2200 }
            ]
        }
    ],
    "meta": {
        "page": 1,
        "per_page": 3,
        "total_pages": 2
    }
}
```

| Field | Description |
|---|---|
| `id` | Package identifier |
| `provider.name` | The broadband provider selling the package |
| `title` | Package name |
| `speed.down`, `speed.up` | Speeds as a value and a unit |
| `term_months` | Minimum contract length in months |
| `setup_cost_pence` | One-off set-up cost in pence |
| `pricing` | The monthly price in pence for each period of the contract |

| Status | Meaning |
|---|---|
| `200` | Success |
| `400` | Invalid postcode or page |
| `401` | Missing or invalid API key |
| `429` | Too many requests |
