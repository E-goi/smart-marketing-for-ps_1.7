# Egoi Email Marketing for Prestashop 1.7.X (V.3.2.4)

Keep your contacts sync with E-goi and increase your sales! Easily design email marketing or SMS campaigns, create the segmentation you want for your contacts or build intuitive automation processes for all channels available on E-goi.

## Getting Started

Clone and code

### Prerequisites

Php enabled server / Mysql enabled server

- Curl lib

### Installing and Deploy

For install, clone the repo, rename folder to smartmarketingps 


And compress

```
$ zip -r smart-marketing-ps.1.7.vx.x.x.zip /home/you/smartmarketingps/
```

Upload to deploy server

### Track&Engage theme hook
If your theme is not calling the hook 'displayTop' the script injection will not work.
For a workaround you can add this hook call to your **header.tpl**
```
{hook h='egoiDisplayTE'}
```

### Changelog
```
-- V.3.2.5
   -- Fix admin sync and e-commerce AJAX actions running before authentication / CSRF token check
   -- Restrict mapped customer fields to an allowlist
   -- Fix duplicate SMS reminders on concurrent requests, validate SMS numbers (E.164) and rate limit SMS for guest orders

-- V.3.2.4
   -- Fix unauthenticated config reset and API key validation from front office requests

-- V.3.2.3
   -- Fix SQL injection on store_id parameter (cellphone sync and contacts sync)

-- V.3.2.2
   -- Add price drop system journey

-- V.3.2.1
   -- Fix sync logic for clients with the plugin already install
   
-- V.3.2.0
   -- Add Back in stock system journey
   
-- V.3.1.9
   -- Add abandoned cart system journey

-- V.3.1.8
   -- Fix newsletter field mapping
   
-- V.3.1.7
   -- Add in_stock to product sync
   -- Bump plugin version to 3.1.7
   
-- V.3.1.6
   -- Add Debug Mode
   -- Bump plugin version to 3.1.5
   
-- V.3.1.5
   -- Add variations synchronization and stock option for synchronization of products
   -- Bump plugin version to 3.1.5
   
-- V.3.1.4
   -- Improve the cart sync process
   -- Bump plugin version to 3.1.4
   
-- V.3.1.3
   -- Add some improvements to map Products
   -- Bump plugin version to 3.1.3
   
-- V.3.1.2
   -- Fix Styling
   -- Bump plugin version to 3.1.2
   
-- V.3.1.1
   -- Add new validation for user groups
   -- Bump plugin version to 3.1.1
   
-- V.3.1.0
   -- Add new Functionality to track all order status by Api
   -- Bump plugin version to 3.1.0

-- V.3.0.9
   -- Added Track Engage event to capture product page views
   -- Bump plugin version to 3.0.9
   
-- V.3.0.8
   -- Add new mapping fields to PrestaShop fields to associate the store name and language with each customer
   -- Bump plugin version to 3.0.8
   
-- V.3.0.7
   -- Add toolbar button for documentation
   -- Bump plugin version to 3.0.7
   
-- V.3.0.6
   -- Add options to product sync, so user can opt to sync categories, descriptions and related products
   -- Fix price and sale price on product sync
   -- Fix decimal cases in sms notifications
   -- Add sync roles to a e-goi extra fields
   -- Bump plugin version to 3.0.6
   
-- V.3.0.5
   -- Fix errors on debug mode
   -- Removed listing of contact lists and creation of contact lists from the plugin's account page
   -- On the customer sync page, locked list of listings to the one originally chosen
   -- Bump plugin version to 3.0.5

-- V.3.0.4
   -- Added verification for when there are no customers and no customers who have subscribed to the newsletter
   -- Bump plugin version to 3.0.4

-- V.3.0.3
   -- Fix Pagination on sync newsletter subscription
   -- Fix Validation to make it compatible with erp
   -- Bump plugin version to 3.0.3

-- V.3.0.2
   -- Fix store id on sync newsletter subscription
   -- Bump plugin version to 3.0.2
   
-- V.3.0.1
   -- Remove unused overrides
   
-- V.3.0.0
   -- Add support to Prestashop until 1.7.8.10
   -- Remove all requests to E-goi deprecated API V2 
   -- Add suport to E-goi API V3
   -- Removed deprecated menu options
   -- Removed deprecated forms
   -- Removed deprecated remarketing
   -- Add composer support
   -- Bumped plugin version until 1.7.8.10
   -- Performance improvements

-- V.2.0.9
   -- Add sync newsletter subscription to Egoi Lists
   -- Improve syncronization flow
   -- Add tag "NewsletterSubscriptions"
   
-- V.2.0.8
   -- Compatibility with EuPago Multibanco plugin

-- V.2.0.7
   -- Fix new e-goi plugin version error on admin dashboard

-- V.2.0.6
   -- Fix headers warning on product sync process

-- V.2.0.5
   -- Improve syncronization flow

-- V.2.0.4
   -- Fix sync contacts phone

-- V.2.0.3
   -- Fix sync contacts field mapping
   -- Fix php warnings

-- V.2.0.2
   -- Improve exception handling and messages

-- V.2.0.1
   -- Improv on sync products. If Product doesn't have short description, description (limited to 800 characters) will be imported.

-- V.2.0.0
   -- Deprecate old forms. iframe and popup forms are now created an shown by using connected sites.
   -- Contact sync (Newsletter subscriber fix)
   -- Deprecate Remarketing option

-- V.1.6.15
   -- Improve Connected Sites flow
   -- Team Permissions
   -- New version notify

-- V.1.6.14
   -- Connected Sites Integration

-- V.1.6.13
   -- Fixed installation errors
   -- Minor fix on Ifthenpay sms

-- V.1.6.12
   -- EuPago sms fix
   -- Senders minor fix

-- V.1.6.11
   -- Synchronization cron performance improvements

-- V.1.6.10
   -- Select conversion state Track&Engage

-- V.1.6.9
   -- Customer info sync with execution window

-- V.1.6.8
   -- Backend order conversion (fix 1.7.7.x prestashop issue #18789)

-- V.1.6.7
   -- Add cellphone field to subscriber

-- V.1.6.6
   -- Better plugin permission flow 

-- V.1.6.5
   -- Failsafe on TE order conversion (modified thankyou page)

-- V.1.6.4
   -- Fix disable/enable menu bug

-- V.1.6.3
   -- Fix WebserviceRequest compatibility

-- V.1.6.2
   -- IfThenPay SMS upgrade

-- V.1.6.1
   -- Perform TE flow optimizations

-- V.1.6.0
   -- Added push notifications

-- V.1.5.6
   -- Bumped readme file
   -- Bumped plugin version
   -- Temporary fix on price and sale price

-- V.1.5.5
   -- Add readme file
   -- Add Changelog to readme file
   -- Bumped plugin version

```
