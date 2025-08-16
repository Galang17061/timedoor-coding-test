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
                                        <span class="medal">
                                            @if($index == 0)
                                                🥇
                                            @elseif($index == 1)
                                                🥈
                                            @elseif($index == 2)
                                                🥉
                                            @endif
                                        </span>
                                    @else
                                        <span class="badge badge-primary rank-badge">{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="author-item">
                                        <div class="author-avatar">
                                            {{ strtoupper(substr($author->name, 0, 1)) }}
                                        </div>
                                        <span class="author-name">{{ $author->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="votes-display">
                                        <div class="progress">
                                            @php 
                                                $max = $authors->max('high_rating_count'); 
                                                $percentage = ($author->high_rating_count / $max) * 100;
                                            @endphp
                                            <div class="progress-bar" style="width: {{ $percentage }}%;"></div>
                                        </div>
                                        <span class="badge badge-accent vote-count">
                                            {{ number_format($author->high_rating_count) }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="empty-state">
                                    <i class="fas fa-users"></i>
                                    No author data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="info-box">
                <p>These rankings are based on books with ratings higher than 5</p>
                <a href="{{ route('books.index') }}" class="btn btn-primary">
                    <i class="fas fa-book"></i> Browse All Books
                </a>
            </div>
        </div>
    </div>
@endsection
