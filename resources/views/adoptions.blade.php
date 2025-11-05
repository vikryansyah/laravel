<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoptions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Adoptions</h1>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Pet</th>
                        <th>Adoption Date</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adoptions as $adoption)
                        <tr>
                            <td>{{ $adoption->id }}</td>
                            <td>{{ $adoption->user->name ?? 'N/A' }}</td>
                            <td>{{ $adoption->animal->name ?? 'N/A' }}</td>
                            <td>{{ $adoption->adoption_date ? \Carbon\Carbon::parse($adoption->adoption_date)->format('d M Y') : 'N/A' }}</td>
                            <td>{{ $adoption->created_at->format('d M Y, H:i') }}</td>
                            <td>{{ $adoption->updated_at->format('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No adoptions found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
