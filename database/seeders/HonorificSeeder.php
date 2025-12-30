<?php

namespace Database\Seeders;

use App\Models\Honorific;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HonorificSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('honorifics')->delete();

        Honorific::create(['id' => 1, 'honorific_type_id' => 1, 'name' => 'Master', 'abbreviation' => NULL, 'description' => 'For boys and young men, or as a style for the heir to a Scottish peerage. It may also be used as a professional title, e.g. for the master of a college or the master of a merchant ship.', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 2, 'honorific_type_id' => 1, 'name' => 'Mister', 'abbreviation' => 'Mr.', 'description' => 'For men, regardless of marital status, who do not have another professional or academic title.[3][4] The variant Mister, with the same pronunciation, is sometimes used to give jocular or offensive emphasis, or to address a man whose name is unknown.', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 3, 'honorific_type_id' => 1, 'name' => 'Messieurs', 'abbreviation' => 'Messrs', 'description' => 'Short for the French Messieurs, is a title used to refer to two or more men in a group', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 4, 'honorific_type_id' => 1, 'name' => 'Miss', 'abbreviation' => 'Miss', 'description' => 'For girls, unmarried women and (in the UK) married women who continue to use their maiden name (although \"Ms\" is often preferred for the last two). In the UK, it has traditionally been used in schools to address female teachers, regardless of marital stat', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 5, 'honorific_type_id' => 1, 'name' => 'Mistress', 'abbreviation' => 'Mrs.', 'description' => 'For married women who do not have another professional or academic title', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 6, 'honorific_type_id' => 1, 'name' => 'Ms', 'abbreviation' => 'Ms.', 'description' => 'For women, regardless of marital status or when marital status is unknown.', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 7, 'honorific_type_id' => 2, 'name' => 'Sir', 'abbreviation' => 'Sir', 'description' => 'For men, formally if they have a British knighthood or if they are a baronet (used with first name or full name, never surname alone) or generally (used on its own) as a term of general respect or flattery', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 8, 'honorific_type_id' => 2, 'name' => 'Gentleman', 'abbreviation' => 'Gentleman', 'description' => 'Originally a social rank, standing below an esquire and above a Yeoman. The term can now refer to any man of good, courteous conduct. It is only generally used as an honorific form of address in the plural (\"gentlemen\" if referring to a group of men, or a', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 9, 'honorific_type_id' => 2, 'name' => 'Sire', 'abbreviation' => 'Sire', 'description' => 'A term of address for a male monarch, previously could be used for a person in a position of authority in general or a lord', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 10, 'honorific_type_id' => 2, 'name' => 'Mistress', 'abbreviation' => 'Mistress', 'description' => 'Mistress is an archaic form of address for a woman, equivalent to Mrs. Used on its own, it was used to address the female head of a household. The titles Mrs, Miss and Ms are abbreviations derived from Mistress. The term is no longer commonly used because of its connotative meaning \"mistress\" is used to refer to a woman with whom a married man is having an affair.', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 11, 'honorific_type_id' => 2, 'name' => 'Madam/maam', 'abbreviation' => 'Madam', 'description' => 'For women, a term of general respect or flattery. Originally used only for a woman of rank or authority.', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 12, 'honorific_type_id' => 3, 'name' => 'Doctor', 'abbreviation' => 'Dr.', 'description' => 'The holder of a doctoral degree (e.g. PhD, EdD, MD, etc.) in many countries and for medical practitioners, dentists and veterinary surgeons (including as a courtesy title in countries where these professionals do not normally hold doctoral degrees), although in some countries it is normal to address surgeons as \"Mr\", \"Ms\", etc', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 13, 'honorific_type_id' => 3, 'name' => 'Professor', 'abbreviation' => 'Prof.', 'description' => 'For a person who holds the academic rank of professor in a university or other institution. In the UK this is a senior academic position and the title is always used in preference to \"Dr\", while in the US it refers to tenured or tenure-track academic staff and the title \"Dr\" is often preferred.', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 14, 'honorific_type_id' => 3, 'name' => 'Associate Professor', 'abbreviation' => 'Assoc. Prof.', 'description' => 'The title associate professor is traditionally used in place of reader in certain countries. Like the reader title it ranks above senior lecturer – which corresponds to associate professor in the North American system – and is broadly equivalent to a North American full professor, as the full professor title is held by far fewer people in the Commonwealth system.', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 15, 'honorific_type_id' => 3, 'name' => 'Assistant Professor', 'abbreviation' => 'Asst. Prof.', 'description' => 'This position is generally taken after earning a doctoral degree and generally after several years of holding one or more postdoctoral researcher positions. It is below the position of associate professor at most universities and is equivalent to the rank of lecturer at most Commonwealth', 'created_at' => now(), 'updated_at' => now()]);
        Honorific::create(['id' => 16, 'honorific_type_id' => 3, 'name' => 'Research Professor', 'abbreviation' => 'Rsch. Prof.', 'description' => 'In a number of countries, the title \"research professor\" refers to a professor who is exclusively or mainly engaged in research, and who has few or no teaching obligations.', 'created_at' => now(), 'updated_at' => now()]);
    }
}
