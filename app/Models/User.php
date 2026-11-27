<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    public const ROLE_LABELS = [
        'admin' => 'Administrateur',
        'user' => 'Utilisateur',
        'manager' => 'Responsable',
        'vise' => 'Vice-président',
        'directeurexecutif' => 'Directeur exécutif',
        'pca' => 'PCA',
        'secretariat' => 'Secrétariat',
        'stagiaire' => 'Stagiaire',
    ];

    public const HR_PERMISSION_LABELS = [
        'rh' => 'Ressources humaines',
        'demandeur' => 'Demandeur',
        'valideur' => 'Valideur',
        'superieur' => 'Supérieur hiérarchique',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom',
        'email',
        'password',
        'file_url',
        'role',
        'permissionrh',
        'fonction',
        'matricule',
        'numcnps',
        'id_service',
        'is_validator',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relation avec le service
    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service');
    }

    public function profilePhotoUrl(): ?string
    {
        $path = $this->file_url;

        if (blank($path)) {
            return null;
        }

        if (dirname($path) === 'uploads/users') {
            return is_file(public_path($path)) ? asset($path) : null;
        }

        return Storage::disk('public')->exists($path) ? asset('storage/'.$path) : null;
    }

    public function roleLabel(): ?string
    {
        return self::ROLE_LABELS[$this->role] ?? $this->role;
    }

    public function hrPermissionLabel(): ?string
    {
        return self::HR_PERMISSION_LABELS[$this->permissionrh] ?? $this->permissionrh;
    }

    public function shareGroups()
    {
        return $this->belongsToMany(ShareGroup::class, 'share_lists', 'id_user', 'id_group')->withTimestamps();
    }

    public function AttestationStages()
    {
        return $this->hasMany(AttestationStage::class, 'id_user');
    }

    public function autorisationsAbsences()
    {
        return $this->hasMany(AutorisationAbsence::class, 'id_user');
    }

    public function certificatsTravail()
    {
        return $this->hasMany(CertificatTravail::class, 'id_user');
    }

    public function attestationsStages()
    {
        return $this->hasMany(AttestationStage::class, 'id_user');
    }

    public function attestationsTravail()
    {
        return $this->hasMany(AttestationTravail::class, 'id_user');
    }

    public function demandesAbsences()
    {
        return $this->hasMany(DemandeAbsence::class, 'id_user');
    }

    public function demandesDepartConges()
    {
        return $this->hasMany(DemandeDepartConges::class, 'id_user');
    }
}
