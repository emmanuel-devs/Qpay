@extends('layouts.admin')

@section('title', 'Investments')
@section('admin_title', 'GLOBAL FUNDS')

@section('content')
    <div class="grid-dashboard" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; margin-bottom: 3rem;">
        <div class="admin-card" style="margin-bottom: 0;">
            <div class="mono" style="color: #444; font-size: 0.75rem; margin-bottom: 1rem;">TOTAL ASSETS</div>
            <div style="font-size: 2rem; font-weight: bold; color: #00ff9d;">$42.5M</div>
        </div>
        <div class="admin-card" style="margin-bottom: 0;">
            <div class="mono" style="color: #444; font-size: 0.75rem; margin-bottom: 1rem;">ACTIVE INVESTORS</div>
            <div style="font-size: 2rem; font-weight: bold;">1,240</div>
        </div>
        <div class="admin-card" style="margin-bottom: 0;">
            <div class="mono" style="color: #444; font-size: 0.75rem; margin-bottom: 1rem;">AVERAGE RETURN</div>
            <div style="font-size: 2rem; font-weight: bold; color: #ffcc00;">14.2%</div>
        </div>
    </div>

    <div class="admin-card">
        <h3 style="margin-bottom: 2rem;">FUND PERFORMANCE</h3>
        <table>
            <thead>
                <tr>
                    <th>FUND NAME</th>
                    <th>STRATEGY</th>
                    <th>USERS</th>
                    <th>PROFIT</th>
                    <th style="text-align: right;">STATUS</th>
                </tr>
            </thead>
            <tbody>
                @foreach([
                    ['name' => 'Tech Alpha Index', 'strategy' => 'AGGRESSIVE', 'users' => '450', 'yield' => '+18.4%'],
                    ['name' => 'Green Energy Bond', 'strategy' => 'CONSERVATIVE', 'users' => '320', 'yield' => '+6.2%'],
                    ['name' => 'Real Estate Trust', 'strategy' => 'BALANCED', 'users' => '470', 'yield' => '+9.1%'],
                ] as $fund)
                <tr>
                    <td class="mono" style="color: var(--admin-primary);">{{ $fund['name'] }}</td>
                    <td><span class="badge-admin mono" style="font-size: 0.6rem;">{{ $fund['strategy'] }}</span></td>
                    <td>{{ $fund['users'] }}</td>
                    <td style="color: #00ff9d;">{{ $fund['yield'] }}</td>
                    <td style="text-align: right;"><i class="fa-solid fa-circle-check" style="color: #00ff9d;"></i></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
