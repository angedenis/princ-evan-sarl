@php
    use App\Models\All_model; $all_model = new All_model();
@endphp

<style>
    /* Variables CSS pour cohérence */
    .modern-result-card-pharma {
        --primary-color: #2563eb;
        --secondary-color: #16835d;
        --danger-color: #ef4444;
        --warning-color: #f59e0b;
        --text-primary: #203653;
        --text-secondary: #71809a;
        --text-muted: #7a899d;
        --bg-light: #f7f9fc;
        --bg-lighter: #f8fafc;
        --bg-lightest: #ffffff;
        --border-color: #e3eaf2;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 12px rgba(32, 54, 83, 0.08);
        --shadow-lg: 0 10px 28px rgba(32, 54, 83, 0.06);
        --shadow-xl: 0 13px 32px rgba(32, 54, 83, 0.09);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .modern-result-card-pharma {
        position: relative;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--bg-lighter) 0%, var(--bg-lightest) 100%);
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-color);
        margin-bottom: 2.5rem;
        padding: 2.5rem 2rem 2rem 2rem;
        border-top: 4px solid var(--secondary-color);
        transition: var(--transition);
        overflow: visible;
        animation: slideInUp 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modern-result-card-pharma:hover {
        box-shadow: var(--shadow-xl);
        transform: translateY(-4px);
    }

    .modern-result-card-pharma .modern-badge-result {
        position: absolute;
        top: -16px;
        left: 2rem;
        background: linear-gradient(135deg, var(--secondary-color) 0%, var(--secondary-dark) 100%);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.95rem;
        border-radius: 20px;
        box-shadow: var(--shadow-md);
        padding: 0.6rem 1.5rem;
        letter-spacing: 0.02em;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .modern-result-card-pharma .badge-icon {
        font-size: 1.1rem;
    }

    .modern-result-card-pharma .table-wrapper {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        background: var(--bg-lightest);
    }

    .modern-result-card-pharma .table {
        background: var(--bg-lightest);
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .modern-result-card-pharma .table thead {
        background: linear-gradient(135deg, #e0f2fe 0%, #cffafe 100%);
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .modern-result-card-pharma .table th {
        color: var(--primary-color);
        font-weight: 700;
        border: none;
        font-size: 0.95rem;
        white-space: nowrap;
        padding: 1.1rem 1.5rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid var(--secondary-color);
    }

    .modern-result-card-pharma .table th:first-child {
        border-radius: 8px 0 0 0;
    }

    .modern-result-card-pharma .table th:last-child {
        border-radius: 0 8px 0 0;
    }

    .modern-result-card-pharma .table tbody tr {
        border-bottom: 1px solid var(--border-color);
        transition: var(--transition);
    }

    .modern-result-card-pharma .table tbody tr:hover {
        background: linear-gradient(90deg, rgba(88, 184, 229, 0.05) 0%, rgba(88, 184, 229, 0.02) 100%);
    }

    .modern-result-card-pharma .table tbody tr:last-child {
        border-bottom: none;
    }

    .modern-result-card-pharma .table-striped tbody tr:nth-of-type(odd) {
        background: var(--bg-lighter);
    }

    .modern-result-card-pharma .table-striped tbody tr:nth-of-type(even) {
        background: var(--bg-lightest);
    }

    .modern-result-card-pharma .table td {
        border: none;
        font-size: 1rem;
        color: var(--text-primary);
        vertical-align: middle;
        padding: 1rem 1.5rem;
        font-weight: 500;
    }

    .modern-result-card-pharma .product-name {
        font-weight: 600;
        color: var(--text-primary);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .modern-result-card-pharma .product-icon {
        color: var(--secondary-color);
        font-size: 1.1rem;
    }

    .modern-result-card-pharma .prix-pharma {
        color: var(--danger-color);
        font-weight: 700;
        font-size: 1.15rem;
        letter-spacing: 0.02em;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.4rem;
    }

    .modern-result-card-pharma .prix-icon {
        font-size: 1rem;
        color: var(--warning-color);
    }

    /* État vide */
    .result-empty {
        text-align: center;
        min-height: 120px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        padding: 2rem;
        color: var(--text-secondary);
    }

    .result-empty-icon {
        font-size: 3rem;
        opacity: 0.3;
        color: var(--secondary-color);
    }

    .result-empty-text {
        font-size: 1.05rem;
        font-weight: 500;
        color: var(--text-secondary);
    }

    /* Scrollbar personnalisée */
    .modern-result-card-pharma .table-wrapper::-webkit-scrollbar {
        height: 8px;
    }

    .modern-result-card-pharma .table-wrapper::-webkit-scrollbar-track {
        background: var(--bg-lighter);
        border-radius: 10px;
    }

    .modern-result-card-pharma .table-wrapper::-webkit-scrollbar-thumb {
        background: var(--secondary-color);
        border-radius: 10px;
    }

    .modern-result-card-pharma .table-wrapper::-webkit-scrollbar-thumb:hover {
        background: var(--secondary-dark);
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .modern-result-card-pharma {
            padding: 2rem 1.5rem 1.5rem 1.5rem;
            margin-bottom: 2rem;
        }

        .modern-result-card-pharma .modern-badge-result {
            left: 1.5rem;
            font-size: 0.85rem;
            padding: 0.5rem 1rem;
        }

        .modern-result-card-pharma .table th,
        .modern-result-card-pharma .table td {
            padding: 0.85rem 1rem;
            font-size: 0.95rem;
        }

        .modern-result-card-pharma .table th {
            font-size: 0.85rem;
        }

        .modern-result-card-pharma .prix-pharma {
            font-size: 1rem;
        }
    }

    @media (max-width: 480px) {
        .modern-result-card-pharma {
            padding: 1.75rem 1rem 1rem 1rem;
            border-radius: 12px;
        }

        .modern-result-card-pharma .modern-badge-result {
            left: 1rem;
            font-size: 0.75rem;
            padding: 0.4rem 0.8rem;
            top: -14px;
        }

        .modern-result-card-pharma .table th,
        .modern-result-card-pharma .table td {
            padding: 0.75rem 0.8rem;
            font-size: 0.9rem;
        }

        .modern-result-card-pharma .table th {
            font-size: 0.8rem;
            letter-spacing: 0;
        }

        .modern-result-card-pharma .prix-pharma {
            font-size: 0.95rem;
        }

    }

    .modern-result-card-pharma {
        overflow: hidden;
        margin: 0;
        padding: 0;
        border: 1px solid #e3eaf2;
        border-top: 1px solid #e3eaf2;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 8px 24px rgba(32, 54, 83, 0.06);
        animation: pharma-result-enter 0.24s ease-out both;
        transform: none;
    }

    .modern-result-card-pharma:hover {
        box-shadow: 0 8px 24px rgba(32, 54, 83, 0.06);
        transform: none;
    }

    .pharma-results-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 18px 20px;
        background: #fff;
    }

    .pharma-results-header__main {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 12px;
    }

    .pharma-results-header__icon {
        display: inline-flex;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #eaf6ef;
        color: #16835d;
        font-size: 19px;
    }

    .pharma-results-header h3 {
        margin: 0;
        color: #203653;
        font-size: 0.98rem;
        font-weight: 750;
    }

    .pharma-results-header p {
        margin: 3px 0 0;
        color: #71809a;
        font-size: 0.82rem;
    }

    .pharma-results-count {
        flex: 0 0 auto;
        padding: 7px 11px;
        border: 1px solid #dce8f6;
        border-radius: 999px;
        background: #f2f7ff;
        color: #176bc0;
        font-size: 0.78rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .modern-result-card-pharma .table-wrapper {
        overflow: auto;
        border-top: 1px solid #edf1f5;
        border-radius: 0;
        box-shadow: none;
    }

    .modern-result-card-pharma .table {
        min-width: 520px;
        background: #fff;
    }

    .modern-result-card-pharma .table thead {
        background: #f5f8fc;
    }

    .modern-result-card-pharma .table th {
        padding: 13px 18px;
        border: 0;
        border-bottom: 1px solid #e8edf2;
        color: #5d7087;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.045em;
    }

    .modern-result-card-pharma .table th:first-child,
    .modern-result-card-pharma .table th:last-child {
        border-radius: 0;
    }

    .modern-result-card-pharma .table td {
        padding: 14px 18px;
        border: 0;
        color: #203653;
        font-size: 0.91rem;
        font-weight: 500;
    }

    .modern-result-card-pharma .table tbody tr:nth-child(even) {
        background: #fbfcfe;
    }

    .modern-result-card-pharma .table tbody tr + tr td {
        border-top: 1px solid #edf1f5;
    }

    .modern-result-card-pharma .table tbody tr:hover {
        background: #f1f7fd;
    }

    .modern-result-card-pharma .product-name {
        gap: 10px;
        color: #263a53;
        font-weight: 600;
    }

    .modern-result-card-pharma .product-icon {
        display: inline-flex;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #eaf6ef;
        color: #16835d;
        font-size: 17px;
    }

    .modern-result-card-pharma .prix-pharma {
        display: inline-flex;
        padding: 6px 10px;
        border: 1px solid #dce8f6;
        border-radius: 9px;
        background: #f2f7ff;
        color: #176bc0;
        font-size: 0.88rem;
        font-weight: 750;
        font-variant-numeric: tabular-nums;
    }

    .modern-result-card-pharma .prix-icon {
        color: #176bc0;
        font-size: 0.95rem;
    }

    .modern-result-card-pharma .result-empty {
        min-height: 170px;
        gap: 12px;
        padding: 26px 20px;
    }

    .modern-result-card-pharma .result-empty-icon {
        display: inline-flex;
        width: 52px;
        height: 52px;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #f1f6fc;
        color: #71809a;
        font-size: 1.5rem;
        opacity: 1;
    }

    .modern-result-card-pharma .result-empty-text {
        margin: 0;
        color: #34465d;
        font-size: 0.96rem;
        font-weight: 700;
    }

    @keyframes pharma-result-enter {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 575.98px) {
        .pharma-results-header {
            align-items: flex-start;
            padding: 15px;
        }

        .pharma-results-count {
            padding: 6px 8px;
            font-size: 0.72rem;
        }

        .modern-result-card-pharma .table th,
        .modern-result-card-pharma .table td {
            padding-right: 13px;
            padding-left: 13px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .modern-result-card-pharma {
            animation: none;
        }
    }
</style>
@if(count($donnees) > 0)
    <div class="modern-result-card-pharma">
        <div class="pharma-results-header">
            <div class="pharma-results-header__main">
                <span class="pharma-results-header__icon"><i class="ti ti-pill" aria-hidden="true"></i></span>
                <div>
                    <h3>Prix des médicaments</h3>
                    <p>Tarifs disponibles pour votre recherche.</p>
                </div>
            </div>
            <span class="pharma-results-count">
                {{ count($donnees) }} résultat{{ count($donnees) > 1 ? 's' : '' }}
            </span>
        </div>
        @php
            $maxHeight = (count($donnees) > 8) ? '65vh' : 'none';
        @endphp
        <div class="table-wrapper" style="max-height: {{$maxHeight}};">
            <table class="table align-middle mb-0" role="table" aria-label="Liste des prix des produits pharmaceutiques">
                <thead>
                    <tr role="row">
                        <th role="columnheader" scope="col">
                            <i class="menu-icon tf-icons ti ti-package"></i> Produit
                        </th>
                        <th role="columnheader" scope="col" class="text-end">
                            <i class="menu-icon tf-icons ti ti-coin"></i> Prix
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($donnees as $value)
                        @php
                            $donnee_prix = $all_model->prix_medicament($value->pr_code);
                            $prixAffiche = (count($donnee_prix) > 0)
                                    ? number_format($donnee_prix[0]->prix_prod, 0, ',', '.') . ' F.CFA'
                                    : '0 F.CFA';
                        @endphp
                        <tr role="row">
                            <td role="cell">
                                <span class="product-name">
                                    <span class="product-icon"><i class="ti ti-pill" aria-hidden="true"></i></span>
                                    <span>{{$value->pr_nom}}</span>
                                </span>
                            </td>
                            <td role="cell" class="text-end">
                                <span class="prix-pharma">
                                    <span class="prix-icon"><i class="ti ti-coin" aria-hidden="true"></i></span>
                                    {{$prixAffiche}}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="modern-result-card-pharma">
        <div class="result-empty">
            <div class="result-empty-icon">
                <i class="menu-icon tf-icons ti ti-search-off"></i>
            </div>
            <p class="result-empty-text">Aucune correspondance trouvée pour votre recherche.</p>
            <small style="color: var(--text-muted); margin-top: 0.5rem;">Veuillez vérifier l'orthographe et réessayer.</small>
        </div>
    </div>
@endif
