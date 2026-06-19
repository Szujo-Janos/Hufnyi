<?php
session_start();

if(isset($_SESSION["uzenet"])) {
echo <<<END
<script>

    $(document).ready(function() {

        // show when page load
        toastr.success('A tevékenység rögzítésre került rendszerünkben.', 'SIKERES ADATFELVITEL!')

    });

</script>

END;

					}

if(isset($_SESSION["hirfolyam"])) {
echo <<<END
<script>

    $(document).ready(function() {

        // show when page load
        toastr.success('Hozzászólás megjelent a hírfolyamon.', 'KÖSZÖNJÜK')

    });

</script>

END;

					}

if(isset($_SESSION["nincs_uzenet"])) {
echo <<<END
<script>

    $(document).ready(function() {

        // show when page load
        toastr.warning('Nincs üzenet megadva.', 'HIBA!')

    });

</script>

END;

					}

if(isset($_SESSION["torolve"])) {
echo <<<END
<script>

    $(document).ready(function() {

        // show when page load
        toastr.success('Bejegyzés sikeresen törölve.', 'KÖSZÖNJÜK')

    });

</script>

END;

					}
?>
