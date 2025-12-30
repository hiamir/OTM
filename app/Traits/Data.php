<?php

namespace App\Traits;

use App\Filament\Admin\Resources\CityResource;
use App\Filament\Admin\Resources\CountryResource;
use App\Filament\Admin\Resources\StateResource;
use App\Filament\Resources\ManuscriptProgressTypeCategoryLabelResource;
use App\Filament\User\Resources\DepartmentDataResource;
use App\Filament\User\Resources\DepartmentDataSpecialityResource;
use App\Filament\User\Resources\DepartmentResource;
use App\Filament\User\Resources\ManuscriptProgressSchemaHasCategoryGroupResource;
use App\Filament\User\Resources\ManuscriptProgressSchemaResource;
use App\Filament\User\Resources\ManuscriptProgressTypeLabelResource;
use App\Filament\User\Resources\ManuscriptWorkFlowResource;
use App\Filament\User\Resources\ManuscriptWorkFlowTaskResource;
use App\Filament\User\Resources\OrganizationResource;
use App\Filament\User\Resources\WebsiteResource;
use App\Models\ManuscriptProgressSchema;
use App\Models\ManuscriptWorkFlowTask;
use App\Models\User;
use Illuminate\Support\Facades\Session;

trait Data
{
	// GET PARAMETERS
	public static function getRecordParameter($name, $record, $variable)
	{
		if (isset($record->$variable)) {
			self::setRecordParameter($name, $record->$variable);

			return Session::get($name);
		}

		return Session::get($name);
	}

	// GET USER ADMIN FULL NAME
    public static function getFullName($user,$withHonorific=true){
	    return $user->full_name;
 return       ($withHonorific)?Eloquent::get_honorific_abbreviation_from_id($user->honorific_id).' '.$user->full_name :  ($user->full_name);
    }

	// SET PARAMETERS

	protected static function setRecordParameter($name, $value)
	{

		Session::put($name, $value);

	}

	//GET RECORD PARAMETER

	public static function CountryUrl($name, $record = null): string

	{
		switch ($name) {
			case 'index':
				return CountryResource::getUrl('index');
			case 'create':
				return CountryResource::getUrl($name,
					[
						'record' => Data::getParameter('countryID'),
					]
				);
			case'edit':
			case'view':
				return CountryResource::getUrl($name,
					[
						'record' => $record->id
					]
				);
			case'delete':
				break;

			case 'states':
				return StateResource::getUrl($name,
					[
						'countryID' => $record->id,
					]
				);
			default:
				return '';
		}

		return '';

	}

	// ORGANIZATION URL

	public static function getParameter($parameter)
	{
		self::setParameter($parameter);

		return Session::get($parameter);
	}

	// DEPARTMENT URL

	protected static function setParameter($parameter)
	{
		if (request($parameter) !== null) {
			Session::put($parameter, request($parameter));
		}
	}

	//SET RECORD PARAMETER

	public static function OrganizationUrl($name, $record = null): string

	{
		switch ($name) {
			case 'index':
				return OrganizationResource::getUrl('index');
			case 'create':
				return OrganizationResource::getUrl($name,
					[
						'record' => Data::getParameter('organizationID'),
					]
				);
			case'edit':
			case'view':
				return OrganizationResource::getUrl($name,
					[
						'record' => $record->id
					]
				);
			case'delete':
				break;

			case 'departments':
				return DepartmentResource::getUrl($name,
					[
						'organizationID' => $record->id,
					]
				);
            case 'department-data':
                return DepartmentDataResource::getUrl($name,
                    [
                        'organizationID' => $record->id,
                    ]
                );
			default:
				return '';
		}

		return '';

	}

	//  DEPARTMENT DATA

    public static function DepartmentDataUrl($name, $record = null): string

    {
        switch ($name) {
            case 'index':
                return DepartmentResource::getUrl('index');
            case 'create':
                return DepartmentResource::getUrl($name,
                    [
//                        'record' => Data::getParameter('organizationID'),
                    ]
                );
            case'edit':
            case'view':
                return DepartmentResource::getUrl($name,
                    [
                        'record' => $record->id
                    ]
                );
            case'delete':
                break;

            case 'department_data_specialities':
                return DepartmentDataSpecialityResource::getUrl($name,
                    [
                        'department_data_specialities' => $record->id,
                    ]
                );
            default:
                return '';
        }

        return '';

    }

	// COUNTRY URL

	public static function DepartmentUrl($name, $record = null): string

	{
		switch ($name) {
			case 'index':
				return DepartmentResource::getUrl('index');
			case 'departments':
			case 'create':
				return DepartmentResource::getUrl($name,
					[
						'organizationID' => Data::getParameter('organizationID'),
					]
				);
			case'edit':
			case'view':
				return DepartmentResource::getUrl($name,
					[
						'record' => $record->id,
						'organizationID' => Data::getParameter('organizationID'),
					]
				);
			case'delete':
				break;

//                        case 'departments':
//                                return DepartmentResource::getUrl($name,
//                                                                  [
//                                                                          'organizationID' => $record->id,
//                                                                  ]
//                                );
			default:
				return '';
		}

		return '';

	}

	// STATE URL

	public static function StateUrl($name, $record = null): string

	{
		switch ($name) {
			case 'index':
				return StateResource::getUrl('index');
			case 'create':
			case 'states':
				return StateResource::getUrl($name,
					[
						'countryID' => Data::getParameter('countryID'),
					]
				);
			case'edit':
			case'view':
				return StateResource::getUrl($name,
					[
						'countryID' => Data::getParameter('countryID'),
						'record' => $record->id
					]
				);
			case'delete':
				break;

			case 'cities':
				return CityResource::getUrl($name,
					[
						'countryID' => Data::getParameter('countryID'),
						'stateID' => $record->id
					]
				);
			default:
				return '';
		}

		return '';

	}

	// CITY URL
	public static function CityUrl($name, $record = null): string

	{
		switch ($name) {
			case 'index':
				return CityResource::getUrl('index');
			case 'create':
			case 'cities':
				return CityResource::getUrl($name,
					[
						'countryID' => Data::getParameter('countryID'),
						'stateID' => Data::getParameter('stateID'),
					]
				);
			case'edit':
			case'view':
				return CityResource::getUrl($name,
					[
						'countryID' => Data::getParameter('countryID'),
						'stateID' => Data::getParameter('stateID'),
						'record' => $record->id
					]
				);
			case'delete':
				break;

//            case 'cities':
//                return CityResource::getUrl($name,
//                    [
//                        'departmentCollectionID' => Data::getParameter('countryID'),
//                        'departmentID'           => $record->id
//                    ]
//                );
			default:
				return '';
		}

		return '';

	}

// MANUSCRIPT PROGRESS TYPE CATEGORY
    public static function LabelsUrl($name, $record = null)
    : string

    {
        switch ($name)
        {
//                case 'create':
//                case 'department-specialities':
//                    return UserAddressResource::getUrl($name,
//                        [
//                            'departmentCollectionID' => Data::getParameter('departmentCollectionID'),
//                            'departmentID'           => Data::getParameter('departmentID'),
//                        ]
//                    );
//                case'edit':
//                case'view':
//                    return UserAddressResource::getUrl($name,
//                        [
//                            'departmentCollectionID' => Data::getParameter('departmentCollectionID'),
//                            'departmentID'           => Data::getParameter('departmentID'),
//                            'record'                 => $record->id
//                        ]
//                    );
//                case'delete':
//                    break;

            case 'labels':
                return ManuscriptProgressTypeLabelResource::getUrl($name,
                    [
                        'categoryID' => $record->id
                    ]
                );
            default:
                return '';
        }

        return '';

    }

    //WORKFLOW

    public static function WorkflowUrl($name, $record = null): string

    {
        switch ($name) {
            case 'index':
                return ManuscriptWorkFlowResource::getUrl('index');
            case 'create':
                return ManuscriptWorkFlowResource::getUrl($name,
                    [
                        'record' => Data::getParameter('workflowID'),
                    ]
                );
            case'edit':
            case'view':
                return ManuscriptWorkFlowResource::getUrl($name,
                    [
                        'record' => $record->id
                    ]
                );
            case'delete':
                break;

            case 'departments':
                return ManuscriptWorkFlowTaskResource::getUrl($name,
                    [
                        'workflowID' => $record->id,
                    ]
                );
            default:
                return '';
        }

        return '';

    }

    //SCHEMA

    public static function ManuscriptSchemaUrl($name, $record = null): string

    {
        switch ($name) {
            case 'index':
                return ManuscriptProgressSchemaResource::getUrl('index');
            case 'create':
                return ManuscriptProgressSchemaResource::getUrl($name,
                    [
                        'record' => Data::getParameter('schemaID'),
                    ]
                );
            case'edit':
            case'view':
                return ManuscriptProgressSchemaResource::getUrl($name,
                    [
                        'record' => $record->id
                    ]
                );
            case'delete':
                break;

            case 'phases':
                return ManuscriptProgressSchemaHasCategoryGroupResource::getUrl($name,
                    [
                        'schemaID' => $record->id,
                    ]
                );
            default:
                return '';
        }

        return '';

    }



    // TASK URL
    public static function TaskUrl($name, $record = null): string

    {
        switch ($name) {
            case 'index':
                return ManuscriptWorkFlowTaskResource::getUrl('index');
            case 'tasks':
            case 'create':
                return ManuscriptWorkFlowTaskResource::getUrl($name,
                    [
                        'workflowID' => Data::getParameter('workflowID'),
                    ]
                );
            case'edit':
            case'view':
                return ManuscriptWorkFlowTaskResource::getUrl($name,
                    [
                        'record' => $record->id,
                        'workflowID' => Data::getParameter('workflowID'),
                    ]
                );
            case'delete':
                break;

            default:
                return '';
        }

        return '';

    }


    // WEBSITE URL
    public static function websiteUrl($name, $record = null): string

    {
        switch ($name) {
            case 'index':
                return WebsiteResource::getUrl('index');
            case 'tasks':
            case 'create':
                return WebsiteResource::getUrl($name);
            case'edit':
            case'view':
                return WebsiteResource::getUrl($name);
            case'delete':
                break;

            default:
                return '';
        }

        return '';

    }

}
