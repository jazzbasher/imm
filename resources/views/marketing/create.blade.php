@extends('adminlte::page')

@section('title', 'Marketing Upload/Mgmt')

@section('content')


@include('partials.flash-messages')

<section class="content">
    <div class="container-fluid">
        <div class="row g-6 justify-content-center">  
            <div class="container py-4"> 
                <h2>Upload Marketing PDF</h2>
                <p><a href="{{ route('marketing.index') }}">&larr; Back to Marketing Library</a></p> 

                @if (session('status'))
                    <div style="color: green; margin-bottom: 1rem;">
                        {{ session('status') }}
                    </div>
                @endif 

                @if ($errors->any())
                    <div style="color: red; margin-bottom: 1rem;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif 

                <form action="{{ route('marketing.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div style="margin-bottom: 1rem;">
                        <label for="title">Document Title</label><br>
                        <input type="text" id="title" name="title" value="{{ old('title') }}" required>
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label for="pdf">PDF File (Max 20MB)</label><br>
                        <input type="file" id="pdf" name="pdf" accept="application/pdf" required>
                    </div>

                    <button type="submit">Upload PDF</button>
                </form>
 
                <hr style="background-color: gray; margin: 2rem 0;">

                <h2>Existing Marketing PDFs</h2>

                @if ($items->isEmpty())
                    <p>No marketing PDFs uploaded yet.</p>
                @else
                    <table border="1" cellpadding="8" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Uploaded</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td>{{ $item->title }}</td>
                                    <td>{{ $item->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('marketing.view', $item) }}" target="_blank">View</a> |
                                        <a href="{{ route('marketing.download', $item) }}">Download</a> |

                                        <form action="{{ route('marketing.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete {{ addslashes($item->title) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="color: red;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif 

            </div>
        </div>
    </div>
</section>
@stop