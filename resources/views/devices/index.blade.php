<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Apple iOS Devices Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body {
            padding: 20px;
            background-color: #f8f9fa;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .table {
            background-color: white;
        }
        .dataTables_wrapper {
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="header">
            <h1>🍎 Apple iOS Devices Database</h1>
            <p class="mb-0">Browse and search Apple device models, identifiers, and specifications</p>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="devicesTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Generation</th>
                            <th>Model</th>
                            <th>Identifier</th>
                            <th>Internal Name</th>
                            <th>A Number</th>
                            <th>Capacity</th>
                            <th>Finish</th>
                            <th>BootROM</th>
                            <th>FCC ID</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 text-muted text-center">
            <small>Data source: <a href="https://theapplewiki.com/wiki/Models" target="_blank">TheAppleWiki Models</a></small>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#devicesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('devices.api') }}',
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                },
                columns: [
                    { data: 'generation', name: 'generation' },
                    { data: 'model', name: 'model' },
                    { data: 'identifier', name: 'identifier' },
                    { data: 'internal_name', name: 'internal_name' },
                    { data: 'a_number', name: 'a_number' },
                    { data: 'capacity', name: 'capacity' },
                    { data: 'finish', name: 'finish' },
                    { data: 'bootrom', name: 'bootrom' },
                    { data: 'fcc_id', name: 'fcc_id' }
                ],
                pageLength: 25,
                order: [[0, 'asc'], [1, 'asc']],
                language: {
                    search: "Search devices:",
                    lengthMenu: "Show _MENU_ devices per page",
                    info: "Showing _START_ to _END_ of _TOTAL_ devices",
                    infoEmpty: "No devices found",
                    infoFiltered: "(filtered from _MAX_ total devices)"
                }
            });
        });
    </script>
</body>
</html>

