@extends('layouts.app')

@section('title', 'Top 10 Authors')

@section('content')
    <div class="card">
        <div class="card-header">
            <h1 class="card-title">Top 10 Most Famous Authors</h1>
            <p>Our most celebrated authors with ratings greater than 5</p>
        </div>
        
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th width="10%">Rank</th>
                            <th width="50%">Author Name</th>
                            <th width="40%">Total Votes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($authors as $index => $author)
                            <tr class="fade-in animate-delay-{{ $index % 3 + 1 }}">
                                <td>
                                    @if($index < 3)
                                        <span style="font-size: 1.5rem; font-weight: bold;">
                                            @if($index == 0)
                                                🥇
                                            @elseif($index == 1)
                                                🥈
                                            @elseif($index == 2)
                                                🥉
                                            @endif
                                        </span>
                                    @else
                                        <span class="badge badge-primary" style="font-size: 1rem;">{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center;">
                                        <div style="width: 40px; height: 40px; border-radius: 50%; background-color: var(--primary); color: white; display: flex; align-items: center; justify-content: center; margin-right: 12px; font-weight: bold;">
                                            {{ strtoupper(substr($author->name, 0, 1)) }}
                                        </div>
                                        <span style="font-weight: 500;">{{ $author->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center;">
                                        <div class="progress" style="flex-grow: 1; height: 10px; background-color: var(--gray-200); border-radius: 5px; overflow: hidden; margin-right: 12px;">
                                            @php 
                                                $max = $authors->max('high_rating_count'); 
                                                $percentage = ($author->high_rating_count / $max) * 100;
                                            @endphp
                                            <div style="height: 100%; width: {{ $percentage }}%; background: linear-gradient(to right, var(--primary), var(--secondary));"></div>
                                        </div>
                                        <span class="badge badge-accent" style="font-size: 0.9rem; min-width: 60px; text-align: center;">
                                            {{ number_format($author->high_rating_count) }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; padding: 2rem;">
                                    <i class="fas fa-users" style="font-size: 2rem; color: var(--gray-300); margin-bottom: 1rem; display: block;"></i>
                                    No author data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 2rem; padding: 1rem; background-color: var(--gray-100); border-radius: var(--radius); text-align: center;">
                <p>These rankings are based on books with ratings higher than 5</p>
                <a href="{{ route('books.index') }}" class="btn btn-primary" style="margin-top: 0.5rem;">
                    <i class="fas fa-book"></i> Browse All Books
                </a>
            </div>
        </div>
    </div>
@endsection
