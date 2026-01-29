<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Plagiat</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            color: #667eea;
            font-size: 32px;
            margin-bottom: 10px;
            text-align: center;
        }

        .subtitle {
            color: #6b7280;
            text-align: center;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .result-box {
            background: #f0fdf4;
            border-left: 4px solid #22c55e;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            animation: fadeIn 0.5s ease;
        }

        .result-box strong {
            color: #15803d;
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
        }

        .result-box pre {
            background: white;
            padding: 15px;
            border-radius: 6px;
            overflow-x: auto;
            font-size: 13px;
            color: #374151;
            white-space: pre-wrap;
        }

        .error-box {
            background: #fef2f2;
            border-left: 4px solid #ef4444;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            color: #991b1b;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #374151;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input[type="text"]:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type="file"] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px 15px;
            background: #f9fafb;
            border: 2px dashed #d1d5db;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #6b7280;
            font-size: 14px;
        }

        .file-input-label:hover {
            background: #f3f4f6;
            border-color: #667eea;
            color: #667eea;
        }

        .file-input-label svg {
            margin-right: 8px;
        }

        .file-name {
            display: block;
            margin-top: 8px;
            font-size: 13px;
            color: #667eea;
            font-weight: 500;
        }

        button[type="submit"] {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        button[type="submit"]:active {
            transform: translateY(0);
        }

        .divider {
            text-align: center;
            margin: 20px 0;
            color: #9ca3af;
            font-size: 13px;
            position: relative;
        }

        .divider::before,
        .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 45%;
            height: 1px;
            background: #e5e7eb;
        }

        .divider::before {
            left: 0;
        }

        .divider::after {
            right: 0;
        }

        /* ---- bouton PDF ---- */
        .download-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 12px 15px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .download-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.4);
        }

        .download-btn:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Check Plagiat</h1>
        <p class="subtitle">Vérifiez l'originalité de vos documents</p>

        @if(session('result'))
            <div class="result-box">
                <strong>✓ Résultat de l'analyse</strong>
                <pre>{{ json_encode(session('result'), JSON_PRETTY_PRINT) }}</pre>
            </div>
        @endif

        @if($errors->any())
            <div class="error-box">
                ⚠ {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('client.check') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="nom">Nom du document</label>
                <input type="text" id="nom" name="nom" placeholder="Ex: Mémoire de recherche 2024" required>
            </div>

            <div class="form-group">
                <label for="contenu">Texte à vérifier</label>
                <textarea id="contenu" name="contenu" placeholder="Collez votre texte ici (optionnel si vous uploadez un fichier)"></textarea>
            </div>

            <div class="divider">OU</div>

            <div class="form-group">
                <label>Importer un fichier</label>
                <div class="file-input-wrapper">
                    <input type="file" id="file" name="file" accept=".txt,.pdf">
                    <label for="file" class="file-input-label">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="17 8 12 3 7 8"></polyline>
                            <line x1="12" y1="3" x2="12" y2="15"></line>
                        </svg>
                        Choisir un fichier .txt ou .pdf
                    </label>
                    <span class="file-name" id="fileName"></span>
                </div>
            </div>

            <button type="submit">Vérifier le plagiat</button>

            <!-- Bouton pour télécharger le rapport PDF -->
          <a href="http://127.0.0.1:8000/api/admin/export-pdf" class="download-btn" target="_blank">
    📑 Télécharger le rapport PDF
</a>
        </form>
    </div>

    <script>
        document.getElementById('file').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            const fileNameDisplay = document.getElementById('fileName');
            if (fileName) {
                fileNameDisplay.textContent = '📄 ' + fileName;
            } else {
                fileNameDisplay.textContent = '';
            }
        });
    </script>
</body>
</html>
