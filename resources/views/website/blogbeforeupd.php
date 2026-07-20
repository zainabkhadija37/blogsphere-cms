@extends('theme.layout.master')
@push('css')
<style>
    select.form-control {
        appearance: auto;
    }
</style>
@endpush
@section('content')
@section('breadcrumb')
<div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
    <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
        <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
            <h1 class="page-heading d-flex text-dark fw-bold fs-3 flex-column justify-content-center my-0">
                {{ config('app.name') }}
            </h1>
            <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                <li class="breadcrumb-item text-muted">
                    <a href="{{ url('home') }}" class="text-muted text-hover-primary">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <span class="bullet bg-gray-400 w-5px h-2px"></span>
                </li>
                <li class="breadcrumb-item text-muted">blogs</li>
            </ul>
        </div>
    </div>
</div>
@endsection
<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-xxl">
        <div class="card">
            <div class="card-header border-0 pt-6">
                <div class="d-flex gap-5">
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                            <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-customer-table-filter="search" class="form-control form-control-solid w-200px ps-13" id="searchBar" placeholder="Search Blogs" />
                        </div>
                    </div>
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                            <select id="filterBox" class="form-control form-control-solid w-200px">
                                <option selected disabled>Select Category</option>
                                @foreach (\App\Models\Category::where('parent_id',0)->get() as $category)
                                <option value="{{ ucwords(str_replace('-', ' ', $category->slug)) }}">
                                    {{ ucwords(str_replace('-', ' ', $category->slug)) }}
                                </option>
                                @if ($loop->last)
                                <option value="">Clear</option>
                                @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                            <select id="filterSubCategory" class="form-control form-control-solid w-200px filterSubCat">
                                <option selected disabled>Select Sub Category</option>
                            </select>
                        </div>
                    </div>

                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                            <select id="filter_lang_Box" class="form-control form-control-solid w-200px">
                                <option selected disabled>Filter Language</option>
                                <option value="en">English</option>
                                <option value="ar">Arabic</option>
                                <option value="">Clear</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="card-toolbar">
                    <div class="d-flex justify-content-end" data-kt-customer-table-toolbar="base">
                        @can('blogs-create')
                        <a class="btn btn-primary" href="{{ route('blogs.create') }}">Add</a>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="card-body pt-0">
                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_customers_table">
                    <thead>
                        <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                            <th class="w-10px pe-2">
                                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                    <input class="form-check-input" type="checkbox" data-kt-check="true" data-kt-check-target="#kt_customers_table .form-check-input" value="1" />
                                </div>
                            </th>
                            <th>category</th>
                            <th>Subcategory</th>
                            <th>title</th>
                            <th>Lang</th>
                            <th>image</th>
                            <th>status</th>
                            <th class="text-end min-w-70px">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600">
                        @foreach ($blogs as $blog)
                        <tr>
                            <td>
                                <div class="form-check form-check-sm form-check-custom form-check-solid">
                                    <input class="form-check-input" type="checkbox" value="{{ $blog->id }}" />
                                </div>
                            </td>
                            <td class="blog_category">{{ ucwords(str_replace('-', ' ', @$blog->getcategory->slug)) }}</td>
                            <td class="blog_subcategory" width="140">
                                @foreach($blog->subcategory ?? [] as $sub_cat)
                                <div>{{ ucwords(str_replace('-', ' ', @$sub_cat->slug)) }}</div>
                                @endforeach
                            </td>
                            <td>{{ ucwords(str_replace('-', ' ', @$blog->slug)) }}</td>
                            <td>{{ @$blog->preffered_lang ?? '' }}</td>
                            <td><img src="{{ asset('website') }}/{{ $blog->mobile ?? 'assets/img/Rectangle-3850.png' }}" width="200" loading="lazy" alt="{{ ucwords(str_replace('-', ' ', @$blog->slug)) }}"></td>
                            <td>{{ $blog->status == 1 ? 'Enable' : 'Disable' }}</td>
                            <td class="text-end">
                                <a href="#" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                                    <i class="ki-duotone ki-down fs-5 ms-1"></i>
                                </a>
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
                                    @can('blogs-list')
                                    <div class="menu-item px-3">
                                        <a href="{{ route('blogs.show', [$blog->id]) }}" class="menu-link px-3">View</a>
                                    </div>
                                    @endcan
                                    @can('blogs-edit')
                                    <div class="menu-item px-3">
                                        <a href="{{ route('blogs.edit', [$blog->id]) }}" class="menu-link px-3">Edit</a>
                                    </div>
                                    @endcan
                                    @can('blogs-delete')
                                    <div class="menu-item px-3">
                                        {!! Form::open(['method' => 'DELETE', 'route' => ['blogs.destroy', $blog->id], 'class' => 'delete-form']) !!}
                                        <a class="menu-link px-3" href="javascript:void(0)" onclick="showDeleteConfirmation(this)">Delete</a>
                                        {!! Form::close() !!}
                                        @endcan
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex justify-content-center">
                {{ $blogs->links('pagination::simple-bootstrap-4') }}
            </div>
        </div>
    </div>
</div>
@stop

@push('js')
<script>
    $(document).ready(function() {
        $("#searchBar").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#kt_customers_table tbody tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
</script>
<script>
    $('#filterBox').on('change', function() {
        var cat = $(this).val();
        $.ajax({
            url: "{{ url('sub_categories') }}",
            method: 'POST',
            data: {
                cat: cat,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#filterSubCategory').empty();
                $('#filterSubCategory').append(`<option selected disabled>Select Sub Category</option>`);
                $.each(response.sub_categories, function(index, item) {
                    var formattedSlug = item.slug.replace(/-/g, ' ');
                    formattedSlug = formattedSlug.replace(/\b\w/g, function(char) {
                        return char.toUpperCase();
                    });
                    $('#filterSubCategory').append(`<option value="${formattedSlug}">${formattedSlug}</option>`);
                });
                $('#filterSubCategory').append(`<option value="">Clear</option>`);

            }

        });
    });
</script>

<script>
    $(document).ready(function() {
        $("#searchBar").on("keyup", function() {
            applyFilters();
        });
        $('#filterBox').on('change', function() {
            applyFilters();
        });
        $('#filterSubCategory').on('change', function() {
            applyFilters();
        });
        $('#filter_lang_Box').on('change', function() {
            applyFilters();
        });

        function applyFilters() {
            var searchValue = $("#searchBar").val().toLowerCase();
            var categoryValue = $('#filterBox').val().toLowerCase();
            var subcategoryValue = $('#filterSubCategory').val().toLowerCase();
            var langValue = $('#filter_lang_Box').val().toLowerCase();
            $("#kt_customers_table tbody tr").each(function() {
                var categoryText = $(this).find('.blog_category').text().toLowerCase();
                var subcategoryText = $(this).find('.blog_subcategory').text().toLowerCase();
                var langText = $(this).find('td:nth-child(5)').text().trim().toLowerCase();
                var isVisible = true;
                if (searchValue !== "") {
                    isVisible = $(this).text().toLowerCase().indexOf(searchValue) > -1;
                }
                if (categoryValue !== "" && isVisible) {
                    isVisible = categoryText.indexOf(categoryValue) > -1;
                }
                if (subcategoryValue !== "" && isVisible) {
                    isVisible = subcategoryText.indexOf(subcategoryValue) > -1;
                }
                if (langValue !== "" && isVisible) {
                    isVisible = langText === langValue;
                }
                $(this).toggle(isVisible);
            });
        }
    });
</script>
<script>
    function applyCategoryFilter() {
        var filterValue = $("#filterBox").val().toLowerCase();

        $("#kt_customers_table tbody tr").filter(function() {
            var text = $(this).text().toLowerCase();
            var matchesFilter = filterValue === "" || text.indexOf(filterValue) > -1;

            $(this).toggle(matchesFilter);
        });
    }

    function applyLanguageFilter() {
        var filterLangValue = $("#filter_lang_Box").val().toLowerCase();

        $("#kt_customers_table tbody tr").each(function() {
            var langText = $(this).find('td:nth-child(5)').text().trim().toLowerCase(); // Adjusted to target the 5th column
            var matchesLangFilter = filterLangValue === "" || langText === filterLangValue || langText.includes(filterLangValue);

            $(this).toggle(matchesLangFilter);
        });
    }
    $("#filterBox").on("change", applyCategoryFilter);
    $("#filter_lang_Box").on("change", applyLanguageFilter);
</script>
@endpush