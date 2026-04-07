<?php declare(strict_types=1);

return [
    "module_name" => "Section",
    "module_name_plural" => "Sections",
    "name" => "Section Name",
    "category" => "Category",
    "resource_type" => "Resource Type",
    "select_category" => "Select Category",
    "select_resource_type" => "Select Resource Type",
    "types" => [
        "audio_video" => "Audio/Video",
        "pdf" => "PDF",
        "content" => "Content",
        "workshop" => "Workshop",
    ],
    "validation" => [
        "name_required" => "Section name is required.",
        "name_unique" => "Section name already exists in the selected category.",
        "category_required" => "Category is required.",
        "resource_type_required" => "Resource type is required.",
        "resource_type_invalid" => "Selected resource type is invalid.",
    ],
    "delete_not_allowed" => "This section contains resources and cannot be deleted.",
];