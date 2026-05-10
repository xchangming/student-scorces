<!DOCTYPE html>
<html>
<head>
    <title>shzhang's学生成绩表</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        h2 { text-align: center; }
        .search-box { width: 250px; }
    </style>
</head>
<body class="p-4">
<div class="container">
    <h2>shzhang's学生成绩表</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- 搜索框 + 添加按钮 --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <form method="GET" action="{{ url('/scores') }}" class="d-flex">
                <input type="text" name="search" class="form-control search-box me-2"
                       placeholder="搜索姓名或成绩" value="{{ request('search') }}">
                <button class="btn btn-outline-primary" type="submit">搜索</button>
                @if(request('search'))
                    <a href="{{ url('/scores') }}" class="btn btn-outline-secondary ms-2">清除</a>
                @endif
            </form>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('students.create') }}" class="btn btn-primary">添加</a>
        </div>
    </div>

    {{-- 表格 --}}
    <table class="table table-bordered">
        <thead>
            <tr><th>姓名</th><th>成绩</th><th>操作</th></tr>
        </thead>
        <tbody>
        @foreach($students as $s)
        <tr>
            <td>{{ $s->name }}</td>
            <td>{{ $s->score }}</td>
            <td>
                {{-- 编辑按钮 --}}
                <a href="{{ route('students.edit', $s) }}" class="btn btn-sm btn-warning">编辑</a>

                {{-- 删除表单 --}}
                <form action="{{ route('students.destroy', $s) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('确定删除？')">删除</button>
                </form>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>

    {{-- 记录统计信息：居中 --}}
    <div class="text-center mt-3">
        共{{ $students->total() }}条记录，第{{ $students->currentPage() }}/{{ $students->lastPage() }}页
    </div>

    {{-- 分页导航：居中 --}}
    <div class="text-center mt-2">
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                {{-- Previous --}}
                @if ($students->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">Previous</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $students->previousPageUrl() }}" rel="prev">Previous</a></li>
                @endif

                {{-- 页码 --}}
                @for ($i = 1; $i <= $students->lastPage(); $i++)
                    <li class="page-item {{ ($students->currentPage() == $i) ? 'active' : '' }}">
                        <a class="page-link" href="{{ $students->url($i) }}">{{ $i }}</a>
                    </li>
                @endfor

                {{-- Next --}}
                @if ($students->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $students->nextPageUrl() }}" rel="next">Next</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link">Next</span></li>
                @endif
            </ul>
        </nav>
    </div>
</div>
</body>
</html>
