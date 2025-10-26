@extends('layouts.admin')

@section('title', 'Gestion des Utilisateurs')
@section('page-title', 'Utilisateurs')

@section('styles')
<style>
    /* Toolbar - Compact */
    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        gap: 12px;
    }

    .search-box {
        flex: 1;
        max-width: 350px;
        position: relative;
    }

    .search-input {
        width: 100%;
        padding: 8px 14px 8px 36px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
        font-family: 'Inter', sans-serif;
        transition: all 0.2s;
    }

    .search-input:focus {
        outline: none;
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 14px;
    }

    .add-btn {
        padding: 8px 16px;
        background: #2563EB;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s;
        white-space: nowrap;
    }

    .add-btn:hover {
        background: #1d4ed8;
    }

    /* Filters - Compact */
    .filters {
        display: flex;
        gap: 8px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .filter-select {
        padding: 6px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 13px;
        font-family: 'Inter', sans-serif;
        color: #64748b;
        background: #fff;
        cursor: pointer;
        transition: all 0.2s;
    }

    .filter-select:hover {
        border-color: #cbd5e1;
    }

    .filter-select:focus {
        outline: none;
        border-color: #2563EB;
    }

    /* Table - Compact */
    .table-container {
        background: #fff;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th {
        background: #f8fafc;
        padding: 12px 14px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e2e8f0;
    }

    .table td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #1e293b;
    }

    .table tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover {
        background: #f8fafc;
    }

    /* User Cell - Compact */
    .user-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563EB 0%, #7C3AED 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 600;
        font-size: 13px;
        flex-shrink: 0;
    }

    .user-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .user-name {
        font-weight: 600;
        color: #1e293b;
        font-size: 13px;
    }

    .user-email {
        font-size: 12px;
        color: #64748b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Badges - Compact */
    .badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 500;
        white-space: nowrap;
    }

    .badge.admin { background: #dbeafe; color: #2563EB; }
    .badge.gestionnaire { background: #ede9fe; color: #7C3AED; }
    .badge.vendeur { background: #ffedd5; color: #F97316; }
    .badge.active { background: #d1fae5; color: #10B981; }
    .badge.inactive { background: #fee2e2; color: #ef4444; }

    /* Actions - Compact */
    .actions {
        display: flex;
        gap: 6px;
    }

    .btn-icon {
        width: 30px;
        height: 30px;
        border: 1px solid #e2e8f0;
        background: #fff;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 13px;
        color: #64748b;
    }

    .btn-icon:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #1e293b;
    }

    .btn-icon.edit:hover {
        border-color: #2563EB;
        color: #2563EB;
        background: #dbeafe;
    }

    .btn-icon.delete:hover {
        border-color: #ef4444;
        color: #ef4444;
        background: #fee2e2;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .toolbar {
            flex-direction: column;
            align-items: stretch;
        }

        .search-box {
            max-width: 100%;
        }

        .table-container {
            overflow-x: auto;
        }

        .table {
            min-width: 700px;
        }

        .filters {
            overflow-x: auto;
            flex-wrap: nowrap;
            padding-bottom: 8px;
        }
    }
</style>
@endsection

@section('content')
<!-- Toolbar -->
<div class="toolbar">
    <div class="search-box">
        <i class="fa-solid fa-search search-icon"></i>
        <form action="{{ route('admin.users.index') }}" method="GET">
            <input type="text" name="search" class="search-input" placeholder="Rechercher un utilisateur..." value="{{ request('search') }}">
        </form>
    </div>
    <a href="{{ route('admin.users.create') }}" class="add-btn">
        <i class="fa-solid fa-plus"></i>
        <span>Ajouter un utilisateur</span>
    </a>
</div>

<!-- Filters -->
<form action="{{ route('admin.users.index') }}" method="GET" id="filterForm">
    <div class="filters">
        <select class="filter-select" name="role" onchange="document.getElementById('filterForm').submit()">
            <option value="">Tous les rôles</option>
            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="gestionnaire" {{ request('role') === 'gestionnaire' ? 'selected' : '' }}>Gestionnaire</option>
            <option value="vendeur" {{ request('role') === 'vendeur' ? 'selected' : '' }}>Vendeur</option>
        </select>
        <select class="filter-select" name="status" onchange="document.getElementById('filterForm').submit()">
            <option value="">Tous les statuts</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Actif</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactif</option>
        </select>
    </div>
</form>

<!-- Users Table -->
<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Utilisateur</th>
                <th>Téléphone</th>
                <th>Rôle</th>
                <th>Statut</th>
                <th>Publications</th>
                <th>Date d'inscription</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users ?? [] as $user)
            <tr>
                <td>
                    <div class="user-cell">
                        <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                        <div class="user-info">
                            <div class="user-name">
                                <a href="{{ route('admin.users.show', $user) }}">{{ $user->name }}</a>
                            </div>
                            <div class="user-email">{{ $user->email }}</div>
                        </div>
                    </div>
                </td>
                <td>{{ $user->phone ?? '-' }}</td>
                <td><span class="badge {{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                <td><span class="badge {{ $user->is_active ? 'active' : 'inactive' }}">{{ $user->is_active ? 'Actif' : 'Inactif' }}</span></td>
                <td>{{ $user->publications_count ?? 0 }}</td>
                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('admin.users.show', $user) }}" class="btn-icon" title="Voir détails" style="background: #f1f5f9; color: #64748b;">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn-icon edit" title="Modifier">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <form action="{{ route('admin.users.toggle-status', $user) }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-icon delete" title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}">
                                <i class="fa-solid fa-{{ $user->is_active ? 'ban' : 'check' }}"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 32px; color: #94a3b8;">
                    Aucun utilisateur trouvé
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if(isset($users) && $users->hasPages())
<div style="margin-top: 16px;">
    {{ $users->links() }}
</div>
@endif
@endsection
