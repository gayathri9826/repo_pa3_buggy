# PA3 Repository (Buggy Version)
This repository intentionally contains **3 bugs** for WA3 assessment:

1) **Login Error (Critical – No password check)**
   - File: `login.php`
   - Behavior: Anyone can log in without validating password.

2) **Typo Error (Simple)**
   - File: `dashboard.php`
   - Behavior: Uses wrong variable `$usr` causing greeting to fail.

3) **Easy Error (Form Field Mismatch)**
   - Files: `task_form.php` + `save_task.php`
   - Behavior: Input uses `name="tsk"` but backend expects `$_POST['title']` → empty title stored.

## Student Tasks
- Retrieve the code, identify affected files.
- Apply `maintenance.html` while fixing.
- Fix all three errors.
- Test to confirm **no bug occurrence**.
- Verify bug fixed with screenshots and commit message.
