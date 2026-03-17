<?php

class Mahasiswa
{
    //list of properties
    protected $nim;
    protected $nama;
    protected $programStudi;
    private $status;

    function __construct()
    {
        $this->status ="Aktif";
    }
    //methods
    function setData($nim, $nama, $programStudi): void
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi; 
    }
    function getData(): array
    {
        return [
        'nim' => $this->nim,
        'nama' => $this->nama,
        'programStudi' => $this->programStudi,
        'aktif' => $this->status
        ];
    }

    function  setStatus($status): void
    {
        $this->status = $status;
    }

    function print():  void
    {
        $data =$this->getData();
        echo "NIM:  ", $this->nim, "<br>";
        echo "Nama:  ", $this->nama, "<br>";
        echo "Program Studi:  ", $this->programStudi, "<br>";
        echo "Status:  ", $this->status, "<br>";
    }
}