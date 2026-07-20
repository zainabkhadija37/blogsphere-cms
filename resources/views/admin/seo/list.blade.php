@extends('Admin.layout.master')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-th-list"></i>SEO Content</h1>
            <p>All the seo content that are present into database are here. </p>
        </div>
        <ul class="app-breadcrumb breadcrumb side">
            <li class="breadcrumb-item"><button type="button" class="btn btn-info btn-sm" onclick="window.location='{{url('/')}}'">
                    <i class="fa fa-home fa-lg"></i>
                </button></li>
            <li class="breadcrumb-item active"><button type="button" class="btn btn-info btn-sm" onclick="window.location='{{route('seo.create')}}'">
                    <i class="fas fa-plus fa-lg"></i>
        </ul>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="tile">
                <div class="tile-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered" id="sampleTable">
                            <thead>
                                <tr>
                                    <th class="text-center" style="vertical-align: middle;">#</th>
                                    <th class="text-center text-uppercase" style="vertical-align: middle;">Title</th>
                                    <th class="text-center  text-uppercase" style="vertical-align: middle;">Keyword</th>
                                    <th class="text-center  text-uppercase" style="vertical-align: middle;">Description</th>
                                    <th class="text-center  text-uppercase" style="vertical-align: middle;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($seo as $seo)
                                <tr>
                                    <td class="text-center" style="vertical-align: middle;">{{ $loop->iteration }}</td>
                                    <td class="text-center  text-uppercase" style="vertical-align: middle;">{{ Str::limit($seo->meta_title,'20','...') }}</td>
                                    <td class="text-center" style="vertical-align: middle;">{!! Str::limit($seo->meta_keyword,'20','...') !!}</td>
                                    <td class="text-center" style="vertical-align: middle;">{!! Str::limit($seo->meta_description,'20','...') !!}</td>
                                    <td class="text-center  text-uppercase" style="vertical-align: middle;">
                                        <button type="button" class="btn btn-info btn-sm" onclick="window.location='{{ route('seo.edit', $seo->id) }}'">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-info btn-sm" onclick="window.location='{{ route('seo.show', $seo->id) }}'">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <form method="POST" action="{{ route('seo.destroy', $seo->id) }}" accept-charset="UTF-8" style="display:inline">
                                            {{ method_field('DELETE') }}
                                            {{ csrf_field() }}
                                            <button type="button" class="btn btn-info btn-sm" title="Delete" onclick="confirmDelete(this.form)">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
   


    </div>
</main>
@endsection