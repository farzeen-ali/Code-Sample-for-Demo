<?php
if(isset($_POST['ip'])){
    echo "<pre>" . shell_exec("ping -c 4 " . $_POST['ip']) . "</pre>";
}
?>
<form method="POST">
    <h1>Network Ping Tools</h1>
    Enter IP to Ping: <input type="text" name="ip">
    <input type="submit" value="Ping Now">
</form>
