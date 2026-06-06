<?php
// Fix dates
DB::statement("UPDATE questions SET deleted_at = NULL WHERE CAST(deleted_at AS CHAR) = '0000-00-00 00:00:00'");
DB::statement("UPDATE questions SET created_at = NULL WHERE CAST(created_at AS CHAR) = '0000-00-00 00:00:00'");
DB::statement("UPDATE questions SET updated_at = NULL WHERE CAST(updated_at AS CHAR) = '0000-00-00 00:00:00'");
echo "Fixed dates.\n";
