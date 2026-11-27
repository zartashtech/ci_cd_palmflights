<?php require_once __DIR__ . '/../env-loader.php'; ?><script>
    $(function() {
        function displayResult(item) {
            $('.alert').show().html('You selected <strong>' + item.value + '</strong>: <strong>' + item.text + '</strong>');
        }

        $('.live-search').typeahead({
            source: <?php
                    $con = new mysqli(env('DB_HOST', 'localhost'), env('DB_USERNAME'), env('DB_PASSWORD'), env('DB_DATABASE', 'fms_db'));

                    $result = $con->query("SELECT DISTINCT place_string FROM places");
                    while ($row = $result->fetch_object()) {
                        $user_arr2[] = $row->place_string;
                    }
                    $result->close();
                    echo json_encode($user_arr2);
                    ?>,
            scrollBar: true,
            onSelect: displayResult
        });
    });
</script>
