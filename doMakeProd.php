<?php


$finalPart = basename(getcwd());

$version = increment_version_in_plugin_file();
increment_info_json($version);
shell_exec("sudo rm -fr /var/www/html/wp-content/plugins/" . $finalPart . "/" . $finalPart);
shell_exec("sudo mkdir /var/www/html/wp-content/plugins/" . $finalPart . "/" . $finalPart);
copy($finalPart . ".php", "/var/www/html/wp-content/plugins/" .  $finalPart . "/" .  $finalPart . "/" . $finalPart . ".php");
shell_exec("sudo rsync -r src " . $finalPart );
shell_exec("sudo rsync -r plugin-update-checker " . $finalPart );
shell_exec("sudo zip -r " . $finalPart . "-$version.zip " . $finalPart);
shell_exec("sudo rm " . $finalPart . ".zip");
shell_exec("sudo cp " . $finalPart . "-$version.zip " . $finalPart . ".zip");
shell_exec("sudo rm -fr " . $finalPart);
$command = "scp -i /home/johndee/sportsman.pem " . $finalPart . ".zip ubuntu@3.13.139.91:/var/www/aiplugin.dev/wp-content/aiplugins/" . $finalPart . ".zip";
echo ($command . PHP_EOL);shell_exec($command);
$command = "scp -i /home/johndee/sportsman.pem " . $finalPart . "_details.json ubuntu@3.13.139.91:/var/www/aiplugin.dev/wp-content/aiplugins/" . $finalPart . "_details.json";
echo ($command . PHP_EOL);shell_exec($command);

function increment_info_json($version){
    $file_name = basename(getcwd()) . "_details.json";
    
    // Check if the JSON file exists
    if (!file_exists($file_name)) {
        echo "Error: JSON file '$file_name' not found." . PHP_EOL;
        return false;
    }
    
    // Read the file contents
    $file_contents = file_get_contents($file_name);
    if ($file_contents === false) {
        echo "Error: Could not read JSON file '$file_name'." . PHP_EOL;
        return false;
    }
    
    // Decode JSON
    $json_data = json_decode($file_contents, true);
    if ($json_data === null) {
        echo "Error: Invalid JSON in file '$file_name'." . PHP_EOL;
        return false;
    }
    
    // Update the version
    $json_data['version'] = (string)$version;
    
    // Encode back to JSON with pretty formatting
    $new_file_contents = json_encode($json_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($new_file_contents === false) {
        echo "Error: Could not encode JSON data." . PHP_EOL;
        return false;
    }
    
    // Write the updated contents back to the file
    if (file_put_contents($file_name, $new_file_contents) !== false) {
        echo "Version updated to $version in '$file_name'" . PHP_EOL;
        return true;
    } else {
        echo "Error: Could not write to JSON file '$file_name'." . PHP_EOL;
        return false;
    }
}

function increment_version_in_plugin_file(){
    $file_name = basename(getcwd()) . ".php";
    
    // Check if the plugin file exists
    if (!file_exists($file_name)) {
        echo "Error: Plugin file '$file_name' not found." . PHP_EOL;
        return false;
    }
    
    // Read the file contents
    $file_contents = file_get_contents($file_name);
    if ($file_contents === false) {
        echo "Error: Could not read plugin file '$file_name'." . PHP_EOL;
        return false;
    }
    
    // Pattern to match the Version line in WordPress plugin header
    $pattern = '/^(\s*\*\s*Version:\s*)(\d+)(\s*)$/m';
    
    if (preg_match($pattern, $file_contents, $matches)) {
        $current_version = (int)$matches[2];
        $new_version = $current_version + 1;
        
        // Replace the version number
        $new_file_contents = preg_replace($pattern, '$1' . $new_version . '$3', $file_contents);
        
        // Write the updated contents back to the file
        if (file_put_contents($file_name, $new_file_contents) !== false) {
            echo "Version incremented from $current_version to $new_version in '$file_name'" . PHP_EOL;
            return $new_version;
        } else {
            echo "Error: Could not write to plugin file '$file_name'." . PHP_EOL;
            return false;
        }
    } else {
        echo "Error: Could not find version line in plugin file '$file_name'." . PHP_EOL;
        return false;
    }
}
