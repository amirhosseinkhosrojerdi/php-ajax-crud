<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="CRUD with PHP, PDO, MariaDB, fetch() and DataTables">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title>Users · PHP AJAX CRUD</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
          integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@3.1.8/css/dataTables.bootstrap5.min.css"
          integrity="sha384-OZKa6QSlaaq/LGR1sBFkYhC0c/nacIFh1chsblhDUxggC9Zb0XLEEMs95i1Kydnt" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/app.css">
</head>
<body class="bg-body-tertiary">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand">PHP AJAX CRUD</span>
    </div>
</nav>

<main class="container">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">Users</h1>
                <button type="button" class="btn btn-primary" id="add-user">Add user</button>
            </div>

            <table id="users" class="table table-striped align-middle w-100">
                <thead>
                <tr>
                    <th>Image</th>
                    <th>First name</th>
                    <th>Last name</th>
                    <th>E-mail</th>
                    <th>Age</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>
</main>

<div class="modal fade" id="user-modal" tabindex="-1" aria-labelledby="user-modal-title" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="user-form" novalidate>
            <div class="modal-header">
                <h2 class="modal-title h5" id="user-modal-title">Add user</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label for="firstname" class="form-label">First name</label>
                        <input class="form-control" id="firstname" name="firstname" maxlength="50" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-sm-6">
                        <label for="lastname" class="form-label">Last name</label>
                        <input class="form-control" id="lastname" name="lastname" maxlength="50" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-sm-8">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" maxlength="120" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-sm-4">
                        <label for="age" class="form-label">Age</label>
                        <input type="number" class="form-control" id="age" name="age" min="1" max="120" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="col-12">
                        <label for="image" class="form-label">Image <span class="text-body-secondary">(JPEG, PNG or WebP, up to 2 MB)</span></label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                        <div class="invalid-feedback"></div>
                        <img id="current-image" class="img-thumbnail mt-2 d-none" width="80" alt="Current image">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="save-button">Save</button>
            </div>
        </form>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="toast" class="toast align-items-center border-0" role="status" aria-live="polite">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@3.1.8/js/dataTables.min.js"
        integrity="sha384-db9oumPM423EegB6BjeUhpz9Z4frvJn1awTYn6d+g4tWBZR2yCZJapTLThWOLHCd" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@3.1.8/js/dataTables.bootstrap5.min.js"
        integrity="sha384-2JCJ65zPWIsFF9Flk2ZSwukEbtRkZygX6+sTerFFqbL7dwPDVsMf2FR3r3XDAub0" crossorigin="anonymous"></script>
<script src="assets/app.js"></script>
</body>
</html>
