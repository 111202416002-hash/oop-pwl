<?php
    class MahasiswaBaru extends Mahasiswa
    {
        private $asalSekolah;

        function __construct()
        {
            parent::__construct();
        }

        function ikutOspek(): variant_mod
        {
            echo "Ikut ospek";
        }

        function setAsalSekolah($asalSekolah): void
        {
            $this->asalSekolah = $asalSekolah;
        }
        //overriding method
        function print(): void
        {
            parent::print();
            echo "Asal Sekolah: ", $this->asalSekolah, "<br>";
        }
    }

