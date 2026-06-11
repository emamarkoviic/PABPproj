<?php
require_once __DIR__ . '/../php/konekcija.php';
require_once __DIR__ . '/CrudInterface.php';

class Prijava implements CrudInterface {
    private $db;
    public function __construct($konekcijaMaju) {
        $this->db = $konekcijaMaju;
    }

    public function create($data) {
        $user_id = $data['user_id'];
        $vrsta_id = $data['vrsta_id'];
        $lokacija = $data['lokacija'];
        $opis = $data['opis'];

        $statement = $this->db->prepare("INSERT INTO prijave (user_id, vrsta_id, lokacija, opis) VALUES (?, ?, ?, ?)");
        $statement->bind_param("iiss", $user_id, $vrsta_id, $lokacija, $opis);
        
        $rezultat = $statement->execute();
        $statement->close();
        return $rezultat;
    }

    public function read($id = null) {
        if ($id !== null) {
            $statement = $this->db->prepare("SELECT * FROM prijave WHERE id = ?");
            $statement->bind_param("i", $id);
            $statement->execute();
            
            $rezultat = $statement->get_result()->fetch_assoc();
            $statement->close();
            return $rezultat;
        } else {
            
            $sql = "SELECT blueprints.*, vrste_problema.naziv AS vrsta_naziv, users.username AS korisnik_ime 
                    FROM prijave AS blueprints
                    JOIN vrste_problema ON blueprints.vrsta_id = vrste_problema.id
                    JOIN users ON blueprints.user_id = users.id 
                    ORDER BY 
                        CASE blueprints.status
                            WHEN 'Na čekanju' THEN 1
                            WHEN 'U procesu' THEN 2
                            WHEN 'Rešen' THEN 3
                            ELSE 4
                        END ASC, 
                        blueprints.id DESC";
            
            return $this->db->query($sql);
        }
    }

    public function update($id, $data) {
        $status = $data['status'];
        $radnik = $data['radnik'];

        $statement = $this->db->prepare("UPDATE prijave SET status = ?, radnik = ? WHERE id = ?");
        $statement->bind_param("ssi", $status, $radnik, $id);
        
        $rezultat = $statement->execute();
        $statement->close();
        return $rezultat;
    }

    public function delete($id) {
        $statement = $this->db->prepare("DELETE FROM prijave WHERE id = ?");
        $statement->bind_param("i", $id);
        
        $rezultat = $statement->execute();
        $statement->close();
        return $rezultat;
    }
}
?>