<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuLog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: linear-gradient(135deg,#0f172a,#111827,#1e293b);
            min-height:100vh;
            color:white;
            font-family:Arial;
        }

        .glass{
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(14px);
            border:1px solid rgba(255,255,255,0.1);
            border-radius:20px;
            box-shadow:0 8px 32px rgba(0,0,0,0.3);
        }

        .title{
            font-size:45px;
            font-weight:bold;
        }

        .upload-box{
            border:2px dashed rgba(255,255,255,0.3);
            padding:40px;
            border-radius:20px;
            transition:0.3s;
        }

        .upload-box:hover{
            transform:scale(1.02);
            border-color:#60a5fa;
        }

        .btn-custom{
            background:linear-gradient(135deg,#3b82f6,#8b5cf6);
            border:none;
            color:white;
            padding:12px 25px;
            border-radius:12px;
            font-weight:bold;
        }

        .file-card{
            transition:0.3s;
        }

        .file-card:hover{
            transform:translateY(-5px);
        }

        .tag{
            background:#334155;
            padding:5px 10px;
            border-radius:10px;
            font-size:12px;
        }

        .folder-badge{
            padding:6px 14px;
            border-radius:12px;
            color:white;
            font-weight:bold;
        }

    </style>

</head>
<body>

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="title">SuLog</h1>
        <p class="text-light">Secure File Management System</p>
    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    <div class="row">

        <div class="col-lg-4">

            <div class="glass p-4 mb-4">

                <h3 class="mb-4">Create Folder</h3>

                <form action="{{ route('folders.store') }}" method="POST">

                    @csrf

                    <input type="text"
                           name="name"
                           class="form-control mb-3"
                           placeholder="Folder Name"
                           required>

                    <input type="color"
                           name="color"
                           class="form-control form-control-color mb-3"
                           value="#6366f1">

                    <button class="btn btn-custom w-100">
                        Create Folder
                    </button>

                </form>

            </div>

            <div class="glass p-4">

                <h3 class="mb-4">Folders</h3>

                @foreach($folders as $folder)

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div class="folder-badge"
                             style="background:{{ $folder->color }}">
                            {{ $folder->name }}
                        </div>

                        <form action="{{ route('folders.destroy',$folder->id) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
                                Delete
                            </button>

                        </form>

                    </div>

                @endforeach

            </div>

        </div>

        <div class="col-lg-8">

            <div class="glass p-4 mb-4">

                <h3 class="mb-4">Upload File</h3>

                <form action="{{ route('files.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="upload-box mb-4">

                        <input type="file"
                               name="file"
                               class="form-control"
                               required>

                    </div>

                    <input type="text"
                           name="title"
                           class="form-control mb-3"
                           placeholder="File Title"
                           required>

                    <select name="folder_id"
                            class="form-control mb-3">

                        <option value="">Select Folder</option>

                        @foreach($folders as $folder)

                            <option value="{{ $folder->id }}">
                                {{ $folder->name }}
                            </option>

                        @endforeach

                    </select>

                    <input type="text"
                           name="tags"
                           class="form-control mb-3"
                           placeholder="Tags">

                    <select name="access_type"
                            class="form-control mb-4">

                        <option value="private">Private</option>
                        <option value="public">Public</option>

                    </select>

                    <button class="btn btn-custom w-100">
                        Upload File
                    </button>

                </form>

            </div>

            <div class="row">

                @foreach($files as $file)

                    <div class="col-md-6 mb-4">

                        <div class="glass p-4 file-card h-100">

                            <h4>{{ $file->title }}</h4>

                            <p class="text-info">
                                .{{ $file->file_type }}
                            </p>

                            <p>
                                {{ number_format($file->file_size / 1024,2) }} KB
                            </p>

                            <p>
                                Version:
                                {{ $file->version }}
                            </p>

                            <p>
                                Access:
                                {{ $file->access_type }}
                            </p>

                            @if($file->folder)

                                <div class="mb-3">

                                    <span class="folder-badge"
                                          style="background:{{ $file->folder->color }}">

                                        {{ $file->folder->name }}

                                    </span>

                                </div>

                            @endif

                            <div class="d-flex gap-2 flex-wrap">

                                <a href="{{ route('files.download',$file->id) }}"
                                   class="btn btn-success btn-sm">
                                    Download
                                </a>

                                <form action="{{ route('files.share',$file->id) }}"
                                      method="POST">

                                    @csrf

                                    <button class="btn btn-warning btn-sm">
                                        Share
                                    </button>

                                </form>

                                <form action="{{ route('files.destroy',$file->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</div>

</body>
</html>