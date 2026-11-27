<?php

// app/Models/Service.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = ['nom'];

    protected $casts = ['is_document_label_active' => 'boolean'];

    public function users()
    {
        return $this->hasMany(User::class, 'id_service');
    }

    public function labeledDocuments()
    {
        return $this->hasMany(Document::class, 'label_service_id');
    }

    public function labeledFiles()
    {
        return $this->hasMany(DocumentFile::class, 'label_service_id');
    }
    
}
