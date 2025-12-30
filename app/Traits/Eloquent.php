<?php

namespace App\Traits;

use App\Models\Admin;
use App\Models\City;
use App\Models\Country;
use App\Models\DepartmentData;
use App\Models\DepartmentType;
use App\Models\DocumentExtension;
use App\Models\Heroicon;
use App\Models\Honorific;
use App\Models\ManuscriptAbstractSubHeadingType;
use App\Models\ManuscriptProgressSchema;
use App\Models\ManuscriptProgressTypeCategory;
use App\Models\ManuscriptProgressTypeCategoryGroup;
use App\Models\ManuscriptType;
use App\Models\Organization;
use App\Models\Role;
use App\Models\State;
use App\Models\TaskStatus;
use App\Models\User;
use App\Models\WebsiteHasImage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

trait Eloquent
{
//  GET ALL ADMINS WITHOUT SUPER ADMIN                                                                                //
    public static function get_all_admins_without_super_admin($column = 'id')
    {
        return Admin::select($column)->whereDoesntHave('roles', function ($q) {
            $q->where('name', __('auth.roles.super_admin.name'));
        })->pluck('id')->toArray();
    }

//  GET ALL ADMINS WITHOUT SUPER ADMIN                                                                                //
    public static function get_all_admins_except_super_admin($column = 'id')
    {
        if (!Auth::guard('admin')->user()->hasRole(__('auth.roles.super_admin.name'))) {
            return Admin::select($column)->withTrashed()->whereDoesntHave('roles', function ($q) {
                $q->where('name', __('auth.roles.super_admin.name'));
            })->pluck('id')->toArray();
        }
    }


//  GET ALL VERIFIED ADMINS USERS WITHOUT SUPER ADMIN                                                                   //
    public static function get_all_verified_admins_without_super_admin($column = 'id')
    {
        if (!Auth::guard('admin')->user()->hasRole(__('auth.roles.super_admin.name'))) {
            return Admin::select($column)->whereDoesntHave('roles', function ($q) {
                $q->where('name', __('auth.roles.super_admin.name'));
            })->whereNotNull('email_verified_at')->pluck('id')->toArray();
        }
        return null;
    }

//  GET ALL ADMINS WITHOUT ADMIN && SUPER ADMIN                                                                   //
    public static function get_all_admins_users_without_roles_admins_super_admins_with_current_admin($column = 'id')
    {
        if (Auth::guard('admin')->user()->hasRole(__('auth.roles.admin.name'))) {
            $admins = [
                __('auth.roles.super_admin.name'),
                __('auth.roles.admin.name')
            ];

            return Admin::select($column)->withTrashed()->where('id', Auth::guard('admin')->user()->id)->orWhereDoesntHave('roles', function ($q) use ($admins) {
                $q->whereIn('name', $admins);
            })->pluck('id')->toArray();
        }
        return null;
    }

//  GET ALL ADMINS WITHOUT ADMIN && SUPER ADMIN                                                                   //
    public static function get_all_admins_users_without_roles_admins_super_admins($column = 'id')
    {
        if (!Auth::guard('admin')->user()->hasRole(__('auth.roles.super_admin.name'))) {
            $admins = [__('auth.roles.super_admin.name'),
                __('auth.roles.admin.name')];

            return Admin::select($column)->withTrashed()->orWhereDoesntHave('roles', function ($q) use ($admins) {
                $q->whereIn('name', $admins);
            })->pluck('id')->toArray();
        }
        return null;
    }


//  GET ALL VERIFIED ADMINS USERS WITHOUT SUPER ADMIN  AND ADMINS                                                       //
    public static function get_all_verified_admins_without_super_admin_and_admins($column = 'id')
    {
        if (!Auth::guard('admin')->user()->hasRole(__('auth.roles.super_admin.name'))) {
            $admins = [__('auth.roles.super_admin.name'),
                __('auth.roles.admin.name')];

            return Admin::select($column)->whereDoesntHave('roles', function ($q) use ($admins) {
                $q->whereIn('name', $admins);
            })->whereNotNull('email_verified_at')->pluck('id')->toArray();
        }
        return null;
    }

//  GET ALL VERIFIED ADMINS USERS WITHOUT SUPER ADMIN  AND ADMINS EXCEPT CURRENT ADMIN                                  //
    public static function get_current_admin($column = 'id')
    {
        if (!Auth::guard('admin')->user()->hasRole(__('auth.roles.super_admin.name'))) {
            $admins = [__('auth.roles.super_admin.name'),
                __('auth.roles.admin.name')];

            return Admin::select($column)->where('id', Auth::guard('admin')->user()->id)
                ->whereNotNull('email_verified_at')->pluck('id')->toArray();
        }
    }

    public static function get_users_without_super_users($column = 'id')
    {
        if (!Auth::guard('web')->user()->hasRole(__('auth.roles.super_user.name'))) {
            $admins = [__('auth.roles.super_user.name'),
                __('auth.roles.super_manager.name')];
            return User::withTrashed()->orWhereDoesntHave('roles', function ($q) use ($admins) {
                $q->whereIn('name', $admins);
            })->pluck('id')->toArray();

        }

        return null;
    }

//  GET ALL ADMINS                                  //
    public static function get_all_admins($column = 'id'): Collection
    {
        return Admin::all();
    }

//  GET CURRENT USER ONLY                                                                    //
    public static function get_current_user($column = 'id')
    {

        if (!Auth::guard('web')->user()->hasRole(__('auth.roles.super_user.name')) && !Auth::guard('web')->user()
                ->hasRole(__('auth.roles.super_manager.name'))) {
            $admins = [__('auth.roles.super_user.name'),
                __('auth.roles.super_manager.name')];

            return User::select($column)->where('id', auth()->user()->id)->withTrashed()->pluck('id')->toArray();
        }

        return null;
    }

// ROLES FOR TASK ASSIGN
    public static function get_users_for_task()
    {
        $roles = Role::all()->pluck('id')->toArray();


        return (User::whereHas('roles', function ($q) use ($roles) {
            $q->whereIn('id', $roles);
        })->get()->pluck('full_name', 'id')->toArray());
    }

//  TASK STATUS
    public static function get_task_status()
    {
        return  TaskStatus::all()->pluck('name','id')->toArray();
    }

    public static function getName($first_name, $last_name): string
    {
        return $first_name . ' ' . $last_name;
    }

//  GET DEFAULT ROLES
    public static function get_default_roles(): array
    {
        return [
            'Editor-in-Chief',
            'Associate Editor',
            'Statistics Editor',
            'Editorial Board Member',
            'Medical editor',
            'Manuscript Checker',
            'Graphics Designer',
            'Web Designer',
            'Web Developer',
            'Proof Reader',
            'Author',
            'Reviewer',
            'Assistant Manager',
            'Layout Editor',
            'Supervisor',
            'Plagiarism Checker',
            'Extyles Checker',
            'Technical Editor'
        ];
    }

//  GET HONORIFIC NAME FROM ID
    public static function get_honorific_abbreviation_from_id($id)
    {
        return Honorific::find($id)->abbreviation;
    }

//  GET ROLE NAME FROM ID
    public static function get_role_name_from_id($id)
    {

        return (Role::find($id) !== null) ? Role::find($id)->name : null;
    }

    //  GET ABSTRACT FROM ARRAY                                  //
    public static function get_manuscript_type_from_id($id)
    {
        $manuscript_type = ManuscriptType::find($id);

        return ($manuscript_type !== null)
            ? $manuscript_type->name
            : null;
    }

    //GET ORGANIZATION NAME FROM ID
    public static function get_organization_name($id){
        return Organization::find($id)->name;
    }

    //GET COUNTRY NAME FROM ID
    public static function get_country_name($id){
        return Country::find($id)->name;
    }

    //GET STATE NAME FROM ID
    public static function get_state_name($id){
        return State::find($id)->name;
    }

    //GET STATE NAME FROM ID
    public static function get_city_name($id){
        return City::find($id)->name;
    }

//GET DEPARTMENT TYPE NAME FROM ID
    public static function get_department_type_name($id){
        return DepartmentType::find($id)->name;
    }

//GET DEPARTMENT TYPE NAME FROM ID
    public static function get_department_type_prefix($id){
        return DepartmentType::find($id)->prefix;
    }

//GET DEPARTMENT NAME FROM ID
    public static function get_department_name($id){
        return DepartmentData::find($id)->name;
    }


//  GET ABSTRACT FROM ARRAY                                  //

    public static function get_manuscript_abstract($abstract)
    {


        if ($abstract !== null) {
            $abstractKey = array_key_first($abstract);
            $abs = '';
            if (!is_array($abstract[$abstractKey])) {
                $arr = json_decode($abstract[$abstractKey], true);
            } else {
                $arr = $abstract[$abstractKey];
            }

            $firstKey = array_key_first($arr);

            $countSubHeadings = count($arr);

            foreach ($arr as $key => $abstract) {
                ($countSubHeadings > 1)
                    ?
                    $abs = ($firstKey === $key)
                        ?
                        $abs . '<span class="font-bold italic inline text-gray-300">' . self::get_manuscript_sub_heading_from_id($key) . '</span>: ' . $abstract
                        :
                        $abs . ' <span class="font-bold italic text-gray-300">' . self::get_manuscript_sub_heading_from_id($key) . '</span>: ' . $abstract
                    :
                    $abs = $abstract;
            }

            return '<p class="inline_p">' . $abs . '</p>';

        } else {
            return 'Abstract not required';
        }

        return '';
    }

//  GET MANUSCRIPT ABSTRACT                                //
    public static function get_manuscript_sub_heading_from_id($id)
    {
        $manuscript_sub_heading_type = ManuscriptAbstractSubHeadingType::find($id);

        return $manuscript_sub_heading_type->name;
    }

    public static function get_all_mime_types_from_array_ids($arrayIDs): array
    {
        $extensions = [];
        foreach ($arrayIDs as $file_type) {
            array_push($extensions, DocumentExtension::find($file_type)->format);
        }

        return $extensions;
    }

//      GET MANUSCRIPT TYPE ID

    public static function get_manuscript_progress_type_category_group_name_from_id($id)
    {
        $manuscript_progress_type = ManuscriptProgressTypeCategory::find($id);
        $manuscript_progress_type_category_group = ManuscriptProgressTypeCategoryGroup::where('id', $manuscript_progress_type->manuscript_progress_type_category_group_id)->first();
        return $manuscript_progress_type_category_group->name;
    }

//      GET MANUSCRIPT TYPE NAME

    public static function get_manuscript_progress_type_category_name_from_id($id)
    {
        $manuscript_progress_type = ManuscriptProgressTypeCategory::find($id);
        return $manuscript_progress_type->name;
    }

    //      GET MANUSCRIPT TYPE NAME

    public static function get_manuscript_progress_type_category_description_from_id($id)
    {

        $manuscript_progress_type = ManuscriptProgressTypeCategory::find($id);
        return $manuscript_progress_type->description;
    }

//      GET MANUSCRIPT TYPE DESCRIPTION

    public static function get_progress($id): array
    {
        $progressJson = (ManuscriptProgressSchema::find($id)->progress);
        $progressWithGroup = [];
        foreach ($progressJson as $key => $value) {
            $value['group'] = Eloquent::get_manuscript_progress_type_category_group_id_from_id($value['name']);
            ($progressWithGroup[$key] = $value);
        }

        $result = array();
        foreach ($progressWithGroup as $element) {
            $result[$element['group']][] = $element;
        }
        ksort($result);
        return $result;
    }

//  GET PROGRESS

    public static function get_manuscript_progress_type_category_group_id_from_id($id)
    {
        $manuscript_progress_type = ManuscriptProgressTypeCategory::find($id);
        $manuscript_progress_type_category_group = ManuscriptProgressTypeCategoryGroup::where('id', $manuscript_progress_type->manuscript_progress_type_category_group_id)->first();
        return $manuscript_progress_type_category_group->id;
    }

//      GET MANUSCRIPT PROGRESS TYPE

    public static function get_manuscript_progress_type_from_category_id($id)
    {
        return ManuscriptProgressTypeCategory::with('manuscript_progress')->where('id', $id)->first();
    }

    public static function get_solid_heroIcon_from_id($id){
        $herocion=Heroicon::find($id);
        return ($herocion->icon_solid);

    }

//      GET ID FROM IDENTIFIER FROM WEBSITE HAS IMAGES
    public static function get_website_image_id_from_identifier($identifier){
        return WebsiteHasImage::where('identifier',$identifier)->first()->id;
    }
}


