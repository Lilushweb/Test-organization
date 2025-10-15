<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::unprepared("
CREATE OR REPLACE FUNCTION check_activity_depth()
RETURNS TRIGGER AS $$
DECLARE
current_id INT;
level INT := 1;
BEGIN
current_id := NEW.parent_id;

WHILE current_id IS NOT NULL LOOP
SELECT parent_id INTO current_id
FROM activities
WHERE id = current_id;

level := level + 1;

IF level > 3 THEN
RAISE EXCEPTION 'Нельзя создавать деятельность глубже 3 уровней';
END IF;
END LOOP;

RETURN NEW;
END;
$$ LANGUAGE plpgsql;
");

        DB::unprepared("
CREATE TRIGGER activity_depth_trigger
BEFORE INSERT OR UPDATE ON activities
FOR EACH ROW
EXECUTE FUNCTION check_activity_depth();
");
    }

    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS activity_depth_trigger ON activities;");
        DB::unprepared("DROP FUNCTION IF EXISTS check_activity_depth();");
    }
};