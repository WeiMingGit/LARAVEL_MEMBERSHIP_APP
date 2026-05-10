<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membership App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-green: #1e7e34;
            --dark-green: #15652b;
            --light-green: #f0fdf4;
        }

        body {
            background-color: #f8f9fa;
        }

        .navbar {
            background-color: var(--primary-green) !important;
            box-shadow: 0 2px 8px rgba(30, 126, 52, 0.15);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }

        .navbar-brand:hover {
            color: var(--light-green) !important;
        }

        .btn-primary {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
        }

        .btn-primary:hover {
            background-color: var(--dark-green);
            border-color: var(--dark-green);
        }

        .badge-primary {
            background-color: var(--primary-green);
        }

        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-top: 4px solid var(--primary-green);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .table thead {
            background-color: var(--light-green);
            color: var(--primary-green);
            font-weight: 600;
        }

        .table tbody tr:hover {
            background-color: rgba(30, 126, 52, 0.02);
        }

        .alert-success {
            background-color: var(--light-green);
            border-color: var(--primary-green);
            color: var(--primary-green);
        }

        .form-label {
            color: var(--primary-green);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-control:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.2rem rgba(30, 126, 52, 0.25);
        }

        .page-header {
            background: linear-gradient(135deg, var(--light-green) 0%, #ffffff 100%);
            padding: 30px 0;
            margin-bottom: 30px;
            border-bottom: 3px solid var(--primary-green);
        }

        .page-header h1 {
            color: var(--primary-green);
            font-weight: 700;
            margin: 0;
        }

        .breadcrumb {
            background-color: transparent;
            padding-left: 0;
        }

        .breadcrumb-item a {
            color: var(--primary-green);
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            @if(\App\Http\Controllers\AuthController::isAuthenticated())
                <a class="navbar-brand" href="{{ route('welcome') }}">🟢 ABC Membership</a>
            @else
                <a class="navbar-brand" href="{{ route('login') }}">🟢 ABC Membership</a>
            @endif
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @if(\App\Http\Controllers\AuthController::isAuthenticated())
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('welcome') ? 'active' : '' }}" href="{{ route('welcome') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}">Members</a>
                    </li>
                    @if(\App\Http\Controllers\AuthController::isAdmin())
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('promotions.*') ? 'active' : '' }}" href="{{ route('promotions.index') }}">Promotions</a>
                    </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('rewards.*') ? 'active' : '' }}" href="{{ route('rewards.index') }}">Rewards</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            {{ \App\Http\Controllers\AuthController::getAuthenticatedMember()->first_name }}
                            @if(\App\Http\Controllers\AuthController::isAdmin())
                            <span class="badge bg-warning text-dark ms-1">Admin</span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('members.show', \App\Http\Controllers\AuthController::getAuthenticatedMember()->id) }}">My Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('welcome') }}">Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link text-white {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-4" role="alert">
            <strong>✓ Success!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
            <strong>⚠ Error!</strong> Please check the form below for errors.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-light text-center py-4 mt-5">
        <div class="container">
            <p class="text-muted mb-0">&copy; 2026 ABC Membership Application. All rights reserved.</p>
        </div>
    </footer>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">⚠️ Delete Confirmation</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="itemNameDisplay"></strong>?</p>
                    <p class="text-danger"><small>⚠️ This action <strong>cannot be undone</strong>. All associated data will be permanently deleted.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Handle delete modal
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const itemType = button.getAttribute('data-item-type');
            const itemId = button.getAttribute('data-item-id');
            const itemName = button.getAttribute('data-item-name');
            
            document.getElementById('itemNameDisplay').textContent = itemName;
            
            // Set correct delete route based on item type
            if (itemType === 'member') {
                document.getElementById('deleteForm').action = '/members/' + itemId;
            } else if (itemType === 'promotion') {
                document.getElementById('deleteForm').action = '/promotions/' + itemId;
            }
        });
    </script>
</body>
</html>