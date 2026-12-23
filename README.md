# Plandalf for Twill

Setup guide with screenshots: https://plandalf.com/docs/websites/twill

Place a Buy button to open a Checkout, an inline Checkout to pay on a page or a Deadline timer to show time remaining. Sellers need a Plandalf account. Free for your first $2k in sales.

## Install

Use Twill 3.6 or later in 3.x with Composer package discovery enabled. Run these in your Laravel application.

    composer config repositories.plandalf vcs https://github.com/plandalf/twill-plandalf
    composer require plandalf/twill-plandalf:^1.0
    php artisan vendor:publish --tag=plandalf-config
    php artisan optimize:clear

In config/plandalf.php set host to admin.plandalf.dev (default) or your subdomain of plandalf.dev. Deadline timers need your shop's own host. Set mode to live (default) or test. Add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test. Leave load_on_every_page false unless every public page needs the script. Clear configuration and page caches after changes.

## Use

Open a module with a block editor. Search for Plandalf, choose a block, enter a Checkout URL or slug or the Timer slug, then save and publish. Select Site default to inherit Mode. The starter style is used until you enter your own class. Previews show placeholders. If your module restricts blocks, include plandalf-buy, plandalf-checkout and plandalf-timer. Use the model's renderBlocks() in the public HTML body on web middleware routes for desktop and any separate mobile templates. Keep the controls in the page document.

Visitor browsers load an async script from Plandalf at https://&lt;host&gt;/js/plandalf-sdk.js once on pages rendering a block or on every public HTML page if selected. The script can request Checkout and timer data. No server requests to Plandalf or keys are required. Remove duplicate embeds. See https://plandalf.com/docs/help/troubleshooting#csp.

## Remove safely

Twill 3.6 needs a definition for each saved block. To keep saved blocks, put this guard in AppServiceProvider::boot before removing the package. It hides those rows while the package is absent. Keep it in place for future page renders.

```php
if (!class_exists(\Plandalf\Twill\PlandalfServiceProvider::class)) {
    twillModel('block')::addGlobalScope('withoutPlandalf', fn ($query) =>
        $query->whereNotIn('type', ['plandalf-buy','plandalf-checkout','plandalf-timer']));
}
```

Remove any explicit block list entries. Run php artisan optimize:clear, composer remove plandalf/twill-plandalf, composer config --unset repositories.plandalf and php artisan optimize:clear again. Purge page caches and restart persistent workers.

Tested with Twill 3.6.0, Laravel 12.78.0, PHP 8.4.19 and SQLite. MIT.
