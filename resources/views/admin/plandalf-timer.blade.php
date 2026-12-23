@twillBlockTitle('Plandalf Deadline timer')
@twillBlockIcon('text')
@twillBlockValidationRules(['timer'=>'required|plandalf_timer'])
<p>Show the time remaining until a deadline.</p>
<x-twill::input name="timer" label="Timer slug" :required="true" note="Deadline timers need your shop’s own host. Enter a slug like spring." />
<x-twill::select name="frame" label="Shows as" default="inline" :options="[['value'=>'inline','label'=>'In the page'],['value'=>'bar','label'=>'Floating bar'],['value'=>'banner','label'=>'Strip at the top of the page']]" />
