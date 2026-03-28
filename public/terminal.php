<?php

// =============================
// SECURITY PASSWORD
// =============================
$access_password = 'kp21'; // CHANGE THIS

if (! isset($_GET['key']) || $_GET['key'] !== $access_password) {
    exit('Unauthorized Access');
}

$output = '';

function findComposerRoot($startDir)
{
    $dir = $startDir;

    while ($dir && $dir !== DIRECTORY_SEPARATOR) {
        if (file_exists($dir.'/composer.json')) {
            return $dir;
        }

        $parent = dirname($dir);
        if ($parent === $dir) {
            break;
        }

        $dir = $parent;
    }

    return $startDir;
}

if (isset($_POST['command'])) {

    $command = $_POST['command'];
    $projectDir = findComposerRoot(__DIR__);

    // Ensure composer can run even when web server user has no HOME configured.
    $homeDir = getenv('HOME');
    if (! $homeDir) {
        $homeDir = $projectDir.'/.terminal-home';
    }

    $composerHome = getenv('COMPOSER_HOME');
    if (! $composerHome) {
        $composerHome = $homeDir.'/.composer';
    }

    if (! is_dir($homeDir)) {
        @mkdir($homeDir, 0775, true);
    }

    if (! is_dir($composerHome)) {
        @mkdir($composerHome, 0775, true);
    }

    $env = $_ENV;
    $env['HOME'] = $homeDir;
    $env['COMPOSER_HOME'] = $composerHome;
    $env['COMPOSER_ALLOW_SUPERUSER'] = '1';

    // Run command exactly like terminal
    $descriptorSpec = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];

    $process = proc_open($command, $descriptorSpec, $pipes, $projectDir, $env);

    if (is_resource($process)) {

        fclose($pipes[0]);

        $stdout = stream_get_contents($pipes[1]);
        fclose($pipes[1]);

        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[2]);

        $return_value = proc_close($process);

        $output = $stdout."\n".$stderr;
    } else {
        $output = 'Command failed to execute.';
    }
}

?>

<!DOCTYPE html>
<html>

<head>
  <title>Full Web Terminal</title>
  <style>
    body {
      background-color: #000;
      color: #00ff00;
      font-family: monospace;
      padding: 20px;
    }

    input {
      width: 80%;
      padding: 10px;
      background: #111;
      color: #0f0;
      border: 1px solid #0f0;
    }

    button {
      padding: 10px 20px;
      background: #0f0;
      border: none;
      cursor: pointer;
    }

    pre {
      background: #111;
      padding: 20px;
      margin-top: 20px;
      white-space: pre-wrap;
      overflow-x: auto;
    }
  </style>
</head>

<body>

  <h2>cPanel Style Web Terminal</h2>

  <form method="POST">
    <input type="text" name="command" placeholder="Enter any command..." required>
    <button type="submit">Run</button>
  </form>

  <pre><?php echo htmlspecialchars($output); ?></pre>

</body>

</html>
