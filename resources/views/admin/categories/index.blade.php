@extends('layouts.admin')

@section('title', 'Gestion des Catégories')
@section('page-title', 'Catégories')

@section('styles')
<style>
    * {
        font-family: 'Inter', sans-serif;
    }

    .page-container {
        padding: 16px;
    }

    /* Toolbar */
    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .add-btn {
        padding: 8px 16px;
        background: #10B981;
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
        text-decoration: none;
    }

    .add-btn:hover {
        background: #059669;
    }

    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin-bottom: 16px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .stat-icon.blue { background: #dbeafe; color: #2563EB; }
    .stat-icon.green { background: #d1fae5; color: #10B981; }
    .stat-icon.purple { background: #e9d5ff; color: #8B5CF6; }

    .stat-info p:first-child {
        font-size: 12px;
        color: #64748b;
        margin: 0 0 2px 0;
    }

    .stat-info p:last-child {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }

    /* Table */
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
        letter-spacing: 0.3px;
        border-bottom: 1px solid #e2e8f0;
    }

    .table td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #334155;
    }

    .table tbody tr:hover {
        background: #f8fafc;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Category Display */
    .category-display {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .category-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .category-emoji {
        font-size: 18px;
    }

    .category-name {
        font-weight: 500;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .category-name i {
        font-size: 14px;
    }

    /* Badge */
    .badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        display: inline-block;
    }

    .badge.success {
        background: #d1fae5;
        color: #065f46;
    }

    .badge.danger {
        background: #fee2e2;
        color: #991b1b;
    }

    /* Actions */
    .action-btns {
        display: flex;
        gap: 6px;
        justify-content: flex-end;
    }

    .action-btn {
        padding: 6px 10px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
    }

    .action-btn.view {
        background: #e0f2fe;
        color: #0369a1;
    }

    .action-btn.view:hover {
        background: #bae6fd;
    }

    .action-btn.edit {
        background: #e0e7ff;
        color: #4338ca;
    }

    .action-btn.edit:hover {
        background: #c7d2fe;
    }

    .action-btn.toggle {
        background: #fef3c7;
        color: #92400e;
    }

    .action-btn.toggle:hover {
        background: #fde68a;
    }

    .action-btn.delete {
        background: #fee2e2;
        color: #991b1b;
    }

    .action-btn.delete:hover {
        background: #fecaca;
    }

    /* Info Box */
    .info-box {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        padding: 12px;
        margin-top: 16px;
        font-size: 13px;
        color: #1e40af;
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .info-box i {
        margin-top: 2px;
        flex-shrink: 0;
    }

    .info-box ul {
        list-style: disc;
        padding-left: 20px;
        margin: 4px 0 0 0;
    }

    .info-box li {
        margin-bottom: 2px;
    }
</style>
@endsection

@section('content')
<div class="page-container">
    <!-- Toolbar -->
    <div class="toolbar">
        <div></div>
        <a href="{{ route('admin.categories.create') }}" class="add-btn">
            <i class="fa-solid fa-plus"></i>
            Nouvelle catégorie
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <div class="stat-info">
                <p>Total Catégories</p>
                <p>{{ $categories->count() }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fa-solid fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <p>Catégories Actives</p>
                <p>{{ $categories->where('is_active', true)->count() }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="fa-solid fa-list"></i>
            </div>
            <div class="stat-info">
                <p>Sous-catégories</p>
                <p>{{ $categories->sum('subcategories_count') }}</p>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Catégorie</th>
                    <th>Sous-catégories</th>
                    <th>Publications</th>
                    <th>Ordre</th>
                    <th>Statut</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>
                        <div class="category-display">
                            <div class="category-icon" style="background-color: {{ $category->color }}22; color: {{ $category->color }};">
                                @if($category->emoji)
                                    <span class="category-emoji">{{ $category->emoji }}</span>
                                @else
                                    <i class="{{ $category->icon }}"></i>
                                @endif
                            </div>
                            <div class="category-name">
                                {{ $category->name }}
                                @if($category->icon)
                                    <i class="{{ $category->icon }}" style="color: {{ $category->color }};"></i>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>{{ $category->subcategories_count }}</td>
                    <td>{{ $category->publications_count }}</td>
                    <td>{{ $category->order }}</td>
                    <td>
                        @if($category->is_active)
                            <span class="badge success">Actif</span>
                        @else
                            <span class="badge danger">Inactif</span>
                        @endif
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="{{ route('admin.categories.subcategories', $category) }}" 
                               class="action-btn view"
                               title="Gérer les sous-catégories">
                                <i class="fa-solid fa-list"></i>
                                Sous-cat
                            </a>
                            <a href="{{ route('admin.categories.edit', $category) }}" 
                               class="action-btn edit"
                               title="Modifier">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.categories.toggle', $category) }}" 
                                  method="POST" 
                                  style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" 
                                        class="action-btn toggle"
                                        title="{{ $category->is_active ? 'Désactiver' : 'Activer' }}">
                                    <i class="fa-solid fa-{{ $category->is_active ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.categories.destroy', $category) }}" 
                                  method="POST" 
                                  style="display: inline;"
                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ? Cette action est irréversible.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="action-btn delete"
                                        title="Supprimer">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">
                        <i class="fa-solid fa-layer-group" style="font-size: 48px; display: block; margin-bottom: 12px; color: #e2e8f0;"></i>
                        Aucune catégorie trouvée
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Info Box -->
    <div class="info-box">
        <i class="fa-solid fa-circle-info"></i>
        <div>
            <strong>Informations importantes :</strong>
            <ul>
                <li>Les catégories inactives ne s'affichent pas sur le site public</li>
                <li>Vous ne pouvez pas supprimer une catégorie contenant des publications</li>
                <li>L'ordre détermine l'affichage sur le site (1 = premier)</li>
            </ul>
        </div>
    </div>
</div>
@endsection
