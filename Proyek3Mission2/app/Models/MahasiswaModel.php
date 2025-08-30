<?php
namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nim', 'nama', 'email', 'jurusan', 'alamat', 'tanggal_lahir'];
    protected $useTimestamps = true;
    
    // Custom query methods
    public function getMahasiswaWithSQL()
    {
        $sql = "SELECT * FROM mahasiswa ORDER BY nama ASC";
        $query = $this->db->query($sql);
        return $query->getResultArray();
    }
    
    public function getMahasiswaByJurusan($jurusan)
    {
        $sql = "SELECT * FROM mahasiswa WHERE jurusan = ? ORDER BY nim ASC";
        $query = $this->db->query($sql, [$jurusan]);
        return $query->getResultArray();
    }
    
    public function searchMahasiswa($keyword)
    {
        $sql = "SELECT * FROM mahasiswa 
                WHERE nama LIKE ? 
                OR nim LIKE ? 
                OR jurusan LIKE ?
                ORDER BY nama ASC";
        $keyword = '%' . $keyword . '%';
        $query = $this->db->query($sql, [$keyword, $keyword, $keyword]);
        return $query->getResultArray();
    }
    
    public function getStatistik()
    {
        $sql = "SELECT 
                    jurusan,
                    COUNT(*) as total,
                    MAX(tanggal_lahir) as termuda,
                    MIN(tanggal_lahir) as tertua
                FROM mahasiswa 
                GROUP BY jurusan";
        $query = $this->db->query($sql);
        return $query->getResultArray();
    }
}