$files = Get-ChildItem -Path "c:\xampp\htdocs\GrievanceManagement" -Recurse -Include *.php,*.js

$replacements = [ordered]@{
    "submitGrievanceProcess\.php" = "process_submit_grievance.php"
    "toggleUserStatusProcess\.php" = "process_toggle_user_status.php"
    "changePasswordProcess\.php" = "process_change_password.php"
    "deleteGrievanceProcess\.php" = "process_delete_grievance.php"
    "updateProfileProcess\.php" = "process_update_profile.php"
    "generateReportProcess\.php" = "process_generate_report.php"
    "updateStatusProcess\.php" = "process_update_status.php"
    "deleteUserProcess\.php" = "process_delete_user.php"
    "registerProcess\.php" = "process_register.php"
    "generate_reports\.php" = "admin_generate_reports.php"
    "signOutProcess\.php" = "process_sign_out.php"
    "signInProcess\.php" = "process_sign_in.php"
    "submit_grievance\.php" = "user_submit_grievance.php"
    "allGrievance\.php" = "admin_all_grievances.php"
    "track_status\.php" = "user_track_status.php"
    "categories\.php" = "admin_manage_categories.php"
    "manageUser\.php" = "admin_manage_users.php"
    "dashboard\.php" = "admin_dashboard.php"
    "profile\.php" = "user_profile.php"
}

foreach ($file in $files) {
    if ($file.FullName -like "*\vendor\*" -or $file.FullName -like "*\.git\*") { continue }
    
    # Read as UTF8
    $content = Get-Content -Path $file.FullName -Raw -Encoding UTF8
    $modified = $false
    
    foreach ($key in $replacements.Keys) {
        $pattern = "(?<=[\s""'/])" + $key + "(?=[?#""'\s])"
        if ($content -match $pattern) {
            $content = [regex]::Replace($content, $pattern, $replacements[$key])
            $modified = $true
        }
        
        # also handle case where it's exactly at the end of the line or before a quote
        # Actually the lookaheads cover spaces and quotes. What about location.href='profile.php'? 
        # The lookbehind covers ' and ".
    }
    
    if ($modified) {
        # Write back with the same encoding
        [System.IO.File]::WriteAllText($file.FullName, $content, [System.Text.Encoding]::UTF8)
        Write-Output "Updated $($file.Name)"
    }
}
