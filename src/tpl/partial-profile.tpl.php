<?php

use arachi\system;
use function arachi\lib\autoload;

$o_system = new system;
$ah_summaries = $o_system->get_summary();
$ah_errors = $o_system->get_error();
?>

<h1>Messages:</h1>
<?php if(!empty($GLOBALS['\arachi\a_messages'])) : ?>
<ul>
  <?php foreach($GLOBALS['\arachi\a_messages'] as $message): ?>
  <li><?= $message ?></li>
  <?php endforeach; ?>
</ul>
<?php endif; ?>
<hr>
<h1>Summaries:</h1>
<?php if(!empty($ah_summaries)) : ?>
<ul>
  <?php foreach($ah_summaries as $h_summary): ?>
  <li><h2><?= $h_summary['name'] ?></h2>
    <?php if(!empty($h_summary['a_messages'])) : ?>
    <ul>
      <?php foreach($h_summary['a_messages'] as $message) : ?>
      <li><?= $message ?></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </li>
  <?php endforeach; ?>
</ul>
<?php endif; ?>
<hr>
<?php foreach(['PHP', 'CRIT', 'ERROR', 'WARN', 'NOTICE', 'INFO', 'DEBUG'] as $error_level) : ?>
<h1><?= $error_level ?>:</h1>
  <?php if(!empty($ah_errors[$error_level])) : ?>
<ul>
    <?php foreach($ah_errors[$error_level] as $h_error): ?>
  <li><?= nl2br($h_error['message']) ?>
      <?php if(!empty($h_error['ah_stack'])) : ?>
    <ul>
        <?php foreach($h_error['ah_stack'] as $h_trace) : ?>
      <li>
        <font color="navy"><?= $h_trace['file'] ?></font>
        <font color="green"><?= " {$h_trace['line']}" ?></font>
        <font color="red"><?= $h_trace['class'] ? "{$h_trace['class']}->{$h_trace['function']}()" : "{$h_trace['function']}()"; ?></font>
      </li>
        <?php endforeach; ?>
    </ul>
      <?php endif; ?>
  </li><br>
    <?php endforeach; ?>
</ul>
  <?php endif; ?>
<hr>
<?php endforeach; ?>
<h1>Call Stack:</h1>
<?php
$h_call_stacks = debug_backtrace(0);
print_r($h_call_stacks)
?>
<hr>
<h1>Included Files:</h1>
<?php
$ah_autoloaded_files = autoload();
$h_autoloaded_files_good = [];
$h_autoloaded_files_bad = [];
foreach($ah_autoloaded_files as $h_autoloaded_file) {
    if(empty($h_autoloaded_file['result'])) {
        $h_autoloaded_files_bad[$h_autoloaded_file['file']] = TRUE;
    } else {
        $h_autoloaded_files_good[$h_autoloaded_file['file']] = TRUE;
    }
}
$a_included_files = get_included_files();
?>
<?php $counter = 1; ?>
<ul>
<?php foreach($a_included_files as $included_file) : ?>
  <li>
  <?= "[$counter]. " ?>
  <?php if(!empty($h_autoloaded_files_bad[$included_file])) : ?>
    <?= "Failed to autoload $included_file." ?>
  <?php elseif(!empty($h_autoloaded_files_good[$included_file])) : ?>
    <?= "Successfully autoloaded $included_file." ?>
  <?php else : ?>
    <?= "Successfully included $included_file." ?>
  <?php endif; ?>
  </li>
  <?php $counter++; ?>
<?php endforeach; ?>
</ul>
