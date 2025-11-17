# Nbg Professional Title Module

This Magento 2 module adds a new customer attribute **Professional title** and exposes it on checkout as a non-mandatory text field (via the standard customer attribute forms).

## Features

- Adds customer attribute `professional_title` (text, optional).
- Visible in Admin customer edit and customer account forms.
- Included in checkout registration form (customers can enter a professional title when creating an account during checkout).

## Compatibility

- Tested with **Magento Open Source 2.4.7**.

## Installation

1. Copy the module into `app/code/nbg/ProfessionalTitle`.
2. Enable the module and run data patches:
   - `bin/magento module:enable Nbg_ProfessionalTitle`
   - `bin/magento setup:upgrade`
3. Flush caches:
   - `bin/magento cache:flush`

