<?php

class Alert
{
    // SET FLASH MESSAGE
    //Alert::set("Berhasil!", "Data berhasil disimpan.", "success");
    public static function set($title, $text, $icon = 'success', $timer = 0)
    {
        $_SESSION['flash'] = [
            'title' => $title,
            'text'  => $text,
            'icon'  => $icon,
            'timer' => $timer
        ];
    }

    // TAMPILKAN FLASH SEKALI
    //Alert::show(); (letakkan di atas </body>)
    public static function show()
    {
        if (!isset($_SESSION['flash'])) {
            return;
        }

        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);

        $title = $flash['title'];
        $text  = $flash['text'];
        $icon  = $flash['icon'];
        $timer = $flash['timer'];

        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: '$title',
                text: '$text',
                icon: '$icon',"
                .($timer > 0 ? "timer: $timer, showConfirmButton: false," : "")."
            });
        </script>
        ";
    }


    // KONFIRMASI DELETE (SweetAlert)
    /*
        <a href="delete_confirm.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Hapus</a>
    */
    public static function confirmDelete($message, $redirectUrl)
    {
        echo "
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                title: 'Anda yakin?',
                text: '$message',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = '$redirectUrl';
                }
            });
        </script>
        ";
    }

}

?>