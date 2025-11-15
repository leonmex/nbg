# Nbg Order Comment Module

This Magento 2 module adds a required "New Order Comment" text area to the shipping address step of the checkout and stores the value on the quote and order. The comment is then displayed on the Admin order view page in its own section.

## Features

- Adds a "New Order Comment" field to the shipping step (checkout).
- Validates that a comment is provided when the feature is enabled.
- Sanitizes the comment (trims whitespace, strips control characters, enforces max length).
- Persists the comment on the quote and copies it to the order on placement.
- Shows the stored comment in a dedicated section on the Admin order view page.
- Simple configuration toggle under **Stores → Configuration → Nbg → Order Comment**.

## Compatibility

- Tested with **Magento Open Source 2.4.7**.

## Installation

1. Copy the module into `app/code/Nbg/OrderComment` (or use your deployment process).
2. Enable the module:
   - `bin/magento module:enable Nbg_OrderComment`
   - `bin/magento setup:upgrade`
3. Flush caches:
   - `bin/magento cache:flush`

## Configuration

In the Magento Admin, go to:

- `Stores → Configuration → Nbg → Order Comment`
  - **Enable**: Yes/No (per store view).

## Usage

- During checkout, customers can enter a comment in the "New Order Comment" field on the shipping step.
- After the order is placed, the comment is available on the order and shown in the Admin order view under the additional information section.

