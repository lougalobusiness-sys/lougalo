@extends('layouts.admin')

@section('title', 'Tarifs Publicitaires')

@section('content')
<div style="max-width: 1200px; margin: 0 auto;">
    <!-- Header -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0;">
                <i class="fa-solid fa-coins" style="color: #F97316;"></i>
                Tarifs Publicitaires
            </h1>
            <p style="color: #64748b; margin-top: 6px; font-size: 13px;">
                Configurez les prix des publicités selon la durée
            </p>
        </div>
        <a href="{{ route('admin.advertisement-prices.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Nouveau Tarif
        </a>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #22c55e;">
            <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 12px; text-align: left; color: #64748b; font-weight: 600; font-size: 13px;">DURÉE</th>
                    <th style="padding: 12px; text-align: left; color: #64748b; font-weight: 600; font-size: 13px;">PRIX</th>
                    <th style="padding: 12px; text-align: left; color: #64748b; font-weight: 600; font-size: 13px;">DESCRIPTION</th>
                    <th style="padding: 12px; text-align: center; color: #64748b; font-weight: 600; font-size: 13px;">STATUT</th>
                    <th style="padding: 12px; text-align: center; color: #64748b; font-weight: 600; font-size: 13px;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prices as $price)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 12px; font-weight: 600; color: #1e293b;">
                            {{ $price->duration_label }}
                        </td>
                        <td style="padding: 12px; font-weight: 700; color: #F97316; font-size: 16px;">
                            {{ $price->formatted_price }}
                        </td>
                        <td style="padding: 12px; color: #64748b; font-size: 13px;">
                            {{ $price->description ?? 'Aucune description' }}
                        </td>
                        <td style="padding: 12px; text-align: center;">
                            @if($price->is_active)
                                <span style="padding: 4px 10px; background: #dcfce7; color: #166534; border-radius: 20px; font-size: 11px; font-weight: 500;">
                                    <i class="fa-solid fa-check-circle"></i> Actif
                                </span>
                            @else
                                <span style="padding: 4px 10px; background: #fee2e2; color: #991b1b; border-radius: 20px; font-size: 11px; font-weight: 500;">
                                    <i class="fa-solid fa-times-circle"></i> Inactif
                                </span>
                            @endif
                        </td>
                        <td style="padding: 12px; text-align: center;">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="{{ route('admin.advertisement-prices.edit', $price) }}" 
                                   class="btn btn-sm btn-primary" title="Modifier">
                                    <i class="fa-solid fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.advertisement-prices.destroy', $price) }}" 
                                      method="POST" style="display: inline;"
                                      onsubmit="return confirm('Désactiver ce tarif ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Désactiver">
                                        <i class="fa-solid fa-ban"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding: 40px; text-align: center; color: #94a3b8;">
                            <i class="fa-solid fa-inbox" style="font-size: 48px; margin-bottom: 12px; display: block;"></i>
                            Aucun tarif configuré
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
