@twillBlockTitle('Plandalf Buy button')
@twillBlockIcon('text')
@twillBlockValidationRules(['link'=>'plandalf_link','label'=>'required|string','timer'=>'nullable|plandalf_timer'])
<p>Open a Checkout when a visitor clicks the button.</p>
<x-twill::input name="link" label="Checkout link" note="Paste a Checkout URL or slug." :required="true" />
<x-twill::input name="label" label="Button text" default="Buy now" :required="true" />
<x-twill::select name="frame" label="Opens as" default="modal" :options="[['value'=>'modal','label'=>'Centred box'],['value'=>'slideout','label'=>'Panel from the side'],['value'=>'bottom','label'=>'Sheet from the bottom'],['value'=>'fullscreen','label'=>'Full screen']]" />
<x-twill::select name="size" label="Checkout size" default="standard" :options="[['value'=>'standard','label'=>'Standard'],['value'=>'compact','label'=>'Compact'],['value'=>'wide','label'=>'Wide'],['value'=>'fullscreen','label'=>'Full screen']]" />
<x-twill::input name="timer" label="Timer slug" note="Optional. Deadline timers need your shop’s own host." />
<x-twill::select name="align" label="Alignment" default="left" :options="[['value'=>'left','label'=>'Left'],['value'=>'center','label'=>'Centre'],['value'=>'right','label'=>'Right']]" />
<x-twill::input name="css" label="CSS class" default="plandalf-buy" note="The starter style is used until you enter your own class." />
<x-twill::select name="mode" label="Mode" default="default" :options="[['value'=>'default','label'=>'Site default'],['value'=>'live','label'=>'Live'],['value'=>'test','label'=>'Test']]" note="Add your site’s address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test." />
