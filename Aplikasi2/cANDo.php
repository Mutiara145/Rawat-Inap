<?php

//Namespace
namespace UASPemWeb2;

// Class & Object
class Person
{
    // Encapsulation
    private $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function getName()
    {
        return $this->name;
    }
}

// Inheritance
class Patient extends Person
{
    private $diagnosis;
    private $progress;
    private $allergy;
    private $admissionDate;
    private $dischargeDate;

    public function __construct($name, $diagnosis, $progress, $allergy, $admissionDate, $dischargeDate)
    {
        parent::__construct($name);
        $this->diagnosis = $diagnosis;
        $this->progress = $progress;
        $this->allergy = $allergy;
        $this->admissionDate = $admissionDate;
        $this->dischargeDate = $dischargeDate;
    }

    public function getDiagnosis()
    {
        return $this->diagnosis;
    }

    public function getProgress()
    {
        return $this->progress;
    }

    public function getAllergy()
    {
        return $this->allergy;
    }

    public function getAdmissionDate()
    {
        return $this->admissionDate;
    }

    public function getDischargeDate()
    {
        return $this->dischargeDate;
    }

    public function getDaysAdmitted()
    {
        if ($this->admissionDate === 'Tidak ada' || !$this->admissionDate) {
            return 'Belum ada tanggal';
        }

        $admission = new \DateTime($this->admissionDate);

        if ($this->dischargeDate && $this->dischargeDate != '0000-00-00') {
            $discharge = new \DateTime($this->dischargeDate);
            if ($admission && $discharge) {
                return $admission->diff($discharge)->days . ' hari';
            }
        }

    }

    public function getRoomName()
    {
        $diseaseToRoom = [
            'Asma' => 'Melati',
            'Demam Berdarah' => 'Mawar',
            'Diabetes' => 'Anggrek',
            'Patah Tulang' => 'Merah',
            'Pneumonia' => 'Biru'
        ];
        return $diseaseToRoom[$this->diagnosis] ?? 'Tidak Diketahui';
    }
}
?>