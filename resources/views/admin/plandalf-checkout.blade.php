@twillBlockTitle('Plandalf inline Checkout')
@twillBlockIcon('text')
@twillBlockValidationRules(['link'=>'plandalf_link'])
<p>Let visitors pay on this page.</p>
<x-twill::input name="link" label="Checkout link" note="Paste a Checkout URL or slug." :required="true" />
<x-twill::select name="mode" label="Mode" default="default" :options="[['value'=>'default','label'=>'Site default'],['value'=>'live','label'=>'Live'],['value'=>'test','label'=>'Test']]" note="Add your site’s address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test." />
