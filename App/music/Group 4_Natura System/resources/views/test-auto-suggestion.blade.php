<!DOCTYPE html>
<html>
<head>
    <title>Test Auto Suggestion</title>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    @livewireStyles
</head>
<body>
    <div class="container mt-5">
        <h1>Test Auto Suggestion</h1>
        
        <div class="row">
            <div class="col-md-6">
                <h3>Material Search Test</h3>
                @livewire('admin.raw-materials.material-search', [
                    'fieldName' => 'name',
                    'placeholder' => 'Search material...'
                ])
            </div>
            
            <div class="col-md-6">
                <h3>Category Search Test</h3>
                @livewire('admin.raw-materials.category-search')
            </div>
        </div>
    </div>
    
    @livewireScripts
</body>
</html>
