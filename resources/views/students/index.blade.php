<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<link rel="stylesheet" href="/vendor/toastr/toastr.min.css">


<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>



<div class="container mt-4">

    <div class="row">

        <!-- Left Side: Student ID Card -->
        <div class="col-md-4">
            <div class="card p-3 text-center shadow">
                <h5><b>Student ID Card</b></h5>

                <img src="{{ asset('uploads/default.png') }}" id="previewImg"
                     width="120" class="rounded mb-2" style="margin-left: 130px">

                <h6 id="prevName">Name :</h6>
                <p id="prevBatch">Batch : </p>
                <small id="prevInstitution">Institution Name :</small>
            </div>
        </div>


        <!-- Right Side Form -->
        <div class="col-md-8">
            <div class="card p-3 shadow">
                <h5>Add / Update Student</h5>

                <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col">
                            <label>Name :</label>
                            <input type="text" name="name" class="form-control"
                                   onkeyup="document.getElementById('prevName').innerText=this.value">
                        </div>

                        <div class="col">
                            <label>Batch :</label>
                            <input type="text" name="batch" class="form-control"
                                   onkeyup="document.getElementById('prevBatch').innerText='Batch: ' + this.value">
                        </div>
                    </div>

                    <label class="mt-2">Institution :</label>
                    <input type="text" name="institution" class="form-control"
                           onkeyup="document.getElementById('prevInstitution').innerText=this.value">

                    <label class="mt-2">Photo</label>
                    <input type="file" name="photo" class="form-control"
                           onchange="previewImage(event)">

                    <button class="btn btn-primary mt-3">Submit</button>
                </form>
            </div>
        </div>

    </div>

    <!-- Table List -->
    <div class="card mt-4 p-3 shadow">
        <h5>Student List</h5>

        <table class="table table-bordered mt-3">
            <thead>
                <tr class="text-center">
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Batch</th>
                    <th>Institution</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($students as $s)
                <tr class="text-center">
                    <td>
                        <img src="{{ asset('uploads/students/'.$s->photo) }}"
                             width="50" class="rounded">
                    </td>

                    <td>{{ $s->name }}</td>
                    <td>{{ $s->batch }}</td>
                    <td>{{ $s->institution }}</td>

                    <td>
                        <!-- Edit Modal Button -->
                        <button class="btn btn-sm btn-info"
                                data-bs-toggle="modal"
                                data-bs-target="#edit{{ $s->id }}">
                            Edit
                        </button>


                        <a href="{{ route('students.delete',$s->id) }}"
                           onclick="return confirm('Delete?')"
                           class="btn btn-sm btn-danger">
                            Delete
                        </a>
                    </td>
                </tr>

                <!-- Edit Modal -->
                <div class="modal fade" id="edit{{ $s->id }}">
                    <div class="modal-dialog">
                        <form class="modal-content"
                              action="{{ route('students.update',$s->id) }}"
                              method="POST" enctype="multipart/form-data">

                            @csrf

                            <div class="modal-header">
                                <h5>Edit Student</h5>
                                <button type="button" class="btn-close"
                                        data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">
                                <label>Name</label>
                                <input type="text" name="name"
                                       value="{{ $s->name }}" class="form-control">

                                <label class="mt-2">Batch</label>
                                <input type="text" name="batch"
                                       value="{{ $s->batch }}" class="form-control">

                                <label class="mt-2">Institution</label>
                                <input type="text" name="institution"
                                       value="{{ $s->institution }}" class="form-control">

                                <label class="mt-2">Photo (optional)</label>
                                <input type="file" name="photo" class="form-control">
                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-success">Update</button>
                            </div>
                        </form>
                    </div>
                </div>

                @endforeach
            </tbody>
        </table>
    </div>
</div>




<script>
function previewImage(event){
    const reader = new FileReader();
    reader.onload = function(){
        document.getElementById('previewImg').src = reader.result;
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

<script src="/vendor/toastr/toastr.min.js">

</script>
{{-- {!! Toastr::render() !!} --}}


