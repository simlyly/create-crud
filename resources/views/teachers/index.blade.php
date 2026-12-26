<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Teacher List</h1>
        <a href="{{ route('teachers.create') }}" class="btn btn-info">Add Teacher</a>
        <table class="table table-hover">
            <thead class="table-primary">
                <th >Id</th>
                <th>FULL Name</th>
                <th>Gender</th>
                <th>Tel</th>
                <th>Actions</th>
            </thead>
            <tbody>
                @foreach ($teachers as $t)
                    <tr>
                    <td>{{  $t->id }}</td>
                    <td>{{  $t->full_name }}</td>
                    <td>{{  $t->gender }}</td>
                    <td>{{  $t->tel }}</td>
                    <td><a href="{{ route('teachers.edit', $t->id) }}" class="btn btn-primary">Edit</a>
                        
                        <form method="POST" action="{{ route('teachers.destroy', $t->id) }}" style="display:inline">
                             @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-delete" type="button">Delete</button>
                        </form>

                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
    </div>
    <!-- sweetalert2-->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.querySelectorAll('.btn-delete').forEach(button => {
      button.addEventListener('click', function (e) {
          let form = this.closest('form');
          Swal.fire({
              title: "Delete Confirmation",
              text: "Are you sure to delete this item?",
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#d33",
              cancelButtonColor: "#3085d6",
              confirmButtonText: "Confirm Delete",
              cancelButtonText: "Cancel",
          }).then((result) => {
              if (result.isConfirmed) { form.submit();}
          });
      });
  });
  </script>
  <!-- end of sweetalert2-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js" integrity="sha384-89aa4glufciPv46aKltztWQEmk+Tu9W2RhzXr6VcnUUEub7F8+06RcL2RYLCOHUq" crossorigin="anonymous"></script>
</body>
</html>