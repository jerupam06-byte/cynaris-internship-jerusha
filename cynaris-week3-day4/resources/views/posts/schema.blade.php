@extends('layouts.app')

@section('title', $pageTitle)
@section('meta_description', 'Live database schema inspection showing posts and comments tables, columns, foreign keys, and Eloquent relationships.')

@section('content')
<section class="page-hero">
    <div class="container page-hero-row">
        <div>
            <span class="eyebrow">Week 3 · Day 4 · Live Schema Inspection</span>
            <h1>Database Tables &amp; Relationships</h1>
            <p class="lead">
                Inspected live from <code>{{ $driver }}</code> (<code>{{ $databaseName }}</code>) using
                <code>Schema::getColumns()</code> and <code>Schema::getForeignKeys()</code>.
            </p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('posts.index') }}" class="btn btn-primary">Explore Posts &amp; Comments</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="schema-rel-card card" style="margin-bottom: 1.5rem;">
            <div class="card-header-row">
                <div>
                    <h2>Entity Relationship Diagram (1 : Many)</h2>
                    <p class="card-subtitle">Deleting a row in <code>posts</code> automatically deletes its child rows in <code>comments</code>.</p>
                </div>
                <span class="pill">{{ $postCount + $commentCount }} total records</span>
            </div>

            <div class="er-flow">
                <div class="er-box">
                    <div class="er-box-head">
                        <strong>posts</strong>
                        <span>{{ $postCount }} rows</span>
                    </div>
                    <ul>
                        <li><code>PK</code> id (integer)</li>
                        <li><code>&nbsp;&nbsp;</code> title (varchar)</li>
                        <li><code>&nbsp;&nbsp;</code> body (text)</li>
                        <li><code>&nbsp;&nbsp;</code> created_at / updated_at</li>
                    </ul>
                    <div class="er-method">Post::comments() → hasMany(Comment::class)</div>
                </div>

                <div class="er-arrow" aria-hidden="true">
                    <span class="er-cardinality">1 ─────────── *</span>
                    <small>ON DELETE CASCADE</small>
                </div>

                <div class="er-box">
                    <div class="er-box-head">
                        <strong>comments</strong>
                        <span>{{ $commentCount }} rows</span>
                    </div>
                    <ul>
                        <li><code>PK</code> id (integer)</li>
                        <li><code>FK</code> post_id → posts.id</li>
                        <li><code>&nbsp;&nbsp;</code> author_name (varchar)</li>
                        <li><code>&nbsp;&nbsp;</code> body (text)</li>
                        <li><code>&nbsp;&nbsp;</code> created_at / updated_at</li>
                    </ul>
                    <div class="er-method">Comment::post() → belongsTo(Post::class)</div>
                </div>
            </div>
        </div>

        <div class="schema-tables-grid">
            <div class="card">
                <div class="card-header-row">
                    <h2>Table: <code>posts</code></h2>
                    <span class="pill">{{ $postCount }} rows</span>
                </div>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Column</th>
                                <th>Type</th>
                                <th>Nullable</th>
                                <th>Auto Increment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($postsColumns as $col)
                                <tr>
                                    <td class="mono-cell"><strong>{{ $col['name'] }}</strong></td>
                                    <td class="mono-cell">{{ $col['type'] }}</td>
                                    <td>{{ $col['nullable'] ? 'YES' : 'NO' }}</td>
                                    <td>{{ $col['auto_increment'] ? 'YES' : 'NO' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header-row">
                    <h2>Table: <code>comments</code></h2>
                    <span class="pill">{{ $commentCount }} rows</span>
                </div>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Column</th>
                                <th>Type</th>
                                <th>Nullable</th>
                                <th>Auto Increment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($commentsColumns as $col)
                                <tr>
                                    <td class="mono-cell"><strong>{{ $col['name'] }}</strong></td>
                                    <td class="mono-cell">{{ $col['type'] }}</td>
                                    <td>{{ $col['nullable'] ? 'YES' : 'NO' }}</td>
                                    <td>{{ $col['auto_increment'] ? 'YES' : 'NO' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <h3 style="margin-top: 1.25rem; font-size: 0.95rem;">Foreign Key Constraints</h3>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Column</th>
                                <th>References</th>
                                <th>On Update</th>
                                <th>On Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($commentForeignKeys as $fk)
                                <tr>
                                    <td class="mono-cell"><strong>{{ implode(', ', $fk['columns']) }}</strong></td>
                                    <td class="mono-cell">{{ $fk['foreign_table'] }}({{ implode(', ', $fk['foreign_columns']) }})</td>
                                    <td class="mono-cell">{{ strtoupper($fk['on_update']) }}</td>
                                    <td class="mono-cell"><strong>{{ strtoupper($fk['on_delete']) }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
