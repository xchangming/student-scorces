<!DOCTYPE html>
<html>
<head>
    <title>编辑学生</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h3 class="text-center">编辑学生: {{ $student->name }}</h3>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>姓名</label>
            <input name="name" value="{{ $student->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>成绩</label>
            <input name="score" type="number" value="{{ $student->score }}" class="form-control" min="0" max="100" required>
        </div>
        <button class="btn btn-success">更新</button>
        <a href="{{ url('/scores') }}" class="btn btn-secondary">返回</a>
    </form>
</div>
</body>
</html>
