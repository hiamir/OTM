<?php

namespace App\Traits;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

trait Breadcrumbs
{
    public mixed $parentRecordID, $parentRecordName, $recordID;
    public $currentResource;
    protected string $filamentPath = "App\\Filament\\User\\Resources\\";
    protected string $filamentAdminsPath = "App\\Filament\\Admin\\Resources\\";

    /**
     * @throws \Psr\Container\ContainerExceptionInterface
     * @throws \Psr\Container\NotFoundExceptionInterface
     */
    public function getBreadcrumbs($resource = null): array
    {

        $currentResource = ($resource !== null) ? $resource : static::getResource();
        $this->currentResource = $currentResource;
        $currentSlug = $currentResource::getSlug();
        $currentSlugArray = explode('/', $currentSlug);
        $breadcrumbArray = [];
        $parameters = [];
        $allParameters = [];
        $breadcrumb = $this->getBreadcrumb();

        foreach ($currentSlugArray as $currentSlug) {
            $index = (array_search($currentSlug, $currentSlugArray));
            $resourceArray = explode('-', $currentSlug);
            $resource = $this->makeResource($resourceArray);
            $resourceSlug = $resource::getSlug();
            $resourceModel = $resource::getModel();
            $resourceLabel = $resource::getModelLabel();
            $resourceID = $this->makeResourceID($resourceArray);

            if (Session::exists('resourceIDs')) {
                if (!in_array($resourceID, Session::get('resourceIDs'))) {
                    Session::push('resourceIDs', $resourceID);
                }
            }

            $record = $resourceModel::find(Data::getParameter($resourceID));


            if ($index === 0 && count($currentSlugArray) === 0) {
                array_push($parameters, [$resourceID => Data::getParameter($resourceID)]);

                array_push($breadcrumbArray,
                    [$resource::getUrl() => Str::plural(Str::title($resource::getModelLabel()))],
                    [$resource::getUrl('view', ['record' => Data::getRecordParameter('record', $record, 'id')]) => Str::title(Data::getRecordParameter('record', $record, 'name'))]

                );
            } elseif ($index <= count($currentSlugArray)) {
                array_push($parameters, [$resourceID => Data::getParameter($resourceID)]);

                if ($index === 0) {
                    array_push($breadcrumbArray,
                        [$resource::getUrl() => Str::plural(Str::title($resource::getModelLabel()))],
                        [$resource::getUrl('view', ['record' => Data::getRecordParameter('record', $record, 'id')]) => Str::title(Data::getRecordParameter('record', $record, 'name'))]
                    );
                } else {
                    foreach ($parameters as $parameter) {
                        $allParameters = array_merge($allParameters, $parameter);
                    }
                    if (isset($record->id)) {
                        unset($allParameters[$resourceID]);

                        array_push($breadcrumbArray,
                            ($currentResource !== $resource)
                                ?
                                [$resource::getUrl('view', array_merge(['record' => Data::getRecordParameter('record', $record, 'id')], $allParameters)) => Str::title(Data::getRecordParameter('record', $record, 'name'))]
                                :
                                [$resource::getUrl(Str::slug(Str::plural($resourceLabel)), $allParameters) => Str::plural(Str::title($resource::getModelLabel()))]
                        );
                    } else {

                        array_push($breadcrumbArray,
                            [$resource::getUrl(Str::slug(Str::plural($resourceLabel)), $allParameters) => Str::plural(Str::title($resource::getModelLabel()))]
                        );
                    }
                }
            }
        }
        $finalArray = [];
        array_push($breadcrumbArray, ['#' => $breadcrumb]);

        foreach ($breadcrumbArray as $bread) {
            $finalArray = array_merge($finalArray, $bread);
        }

        return ($finalArray);
    }

    protected function makeResource($resourceArray): string
    {
        $resourceName = '';
        $pathArray = explode('\\', $this->currentResource);
        $path = (in_array('Admin', $pathArray))
            ? $this->filamentAdminsPath
            : $this->filamentPath;

        foreach ($resourceArray as $name) {
            $resourceName = $resourceName . Str::title(Str::singular($name));
        }

        return $path . $resourceName . 'Resource';
    }

    protected function makeResourceID($resourceArray): string
    {
        $resourceName = '';

        foreach ($resourceArray as $name) {
            $resourceName = $resourceName . Str::title(Str::singular($name));
        }

        return Str::lcfirst($resourceName . 'ID');
    }
}
