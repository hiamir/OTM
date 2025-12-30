<?php

namespace App\Http\Controllers\Pages;

use App\Models\Tenant;
use App\Models\Board;
use Illuminate\Support\Str;

class BoardMembersController extends BasePageController
{
    public function index()
    {
        $tenant = Tenant::with('domains')->find('omj');
        abort_if(!$tenant, 404);

        return $tenant->run(function () {

            $board = Board::with([
                'groups' => fn ($q) => $q->orderBy('sort')->with([
                    'subGroups' => fn ($sq) => $sq->orderBy('sort'),
                ]),
                'members' => fn ($q) => $q->whereNull('deleted_at')->orderBy('sort')->with('user'),
            ])->firstOrFail();

            // Filter groups & sub-groups with members
            $groupsWithMembers = $board->groups->filter(function ($group) use ($board) {

                $hasDirectMembers = $board->members
                    ->where('board_group_id', $group->id)
                    ->whereNull('board_sub_group_id')
                    ->isNotEmpty();

                $subGroupsWithMembers = $group->subGroups->filter(function ($subGroup) use ($board, $group) {
                    return $board->members
                        ->where('board_group_id', $group->id)
                        ->where('board_sub_group_id', $subGroup->id)
                        ->isNotEmpty();
                });

                $group->setRelation('subGroups', $subGroupsWithMembers);

                return $hasDirectMembers || $subGroupsWithMembers->isNotEmpty();
            });

            $board->setRelation('groups', $groupsWithMembers->values());

            // Build nav items with 2-letter initials for JS sidebar
            $navItems = [];
            foreach ($board->groups as $group) {

                $directMembers = $board->members
                    ->where('board_group_id', $group->id)
                    ->whereNull('board_sub_group_id');

                if ($directMembers->isNotEmpty()) {
                    $navItems[] = [
                        'id'      => Str::slug($group->name),
                        'name'    => $group->name,
                        'initials'=> $this->tocInitials($group->name),
                    ];
                }

                foreach ($group->subGroups as $subGroup) {

                    $subMembers = $board->members
                        ->where('board_group_id', $group->id)
                        ->where('board_sub_group_id', $subGroup->id);

                    if ($subMembers->isNotEmpty()) {
                        $navItems[] = [
                            'id'       => Str::slug($group->name . '-' . $subGroup->name),
                            'name'     => $subGroup->name,
                            'initials' => $this->tocInitials($subGroup->name),
                        ];
                    }
                }
            }

            // Orphaned members
            $orphaned = $board->members
                ->whereNull('board_group_id')
                ->whereNull('board_sub_group_id');

            if ($orphaned->isNotEmpty()) {
                $navItems[] = [
                    'id'       => 'other-members',
                    'name'     => 'Other Members',
                    'initials' => 'OM',
                ];
            }

            return view('pages.board-members', [
                'board'           => $board,
                'navItems'        => $navItems, // JS can use these for TOC initials
                'title'           => 'Editorial Board | Oman Medical Journal',
                'pageTitle'       => 'Editorial Board Members',
                'metaDescription' => 'Meet the editorial board members and editorial office team of the Oman Medical Journal.',
                'htmlId'          => 'editorial-board-page',
                'htmlClass'       => 'internal-page scroll-smooth',
                'bodyClass'       => 'cms-body bg-gray-50',
            ]);
        });
    }

    /**
     * Generate 2-letter TOC initials
     */
    private function tocInitials(string $name): string
    {
        $words = preg_split('/[\s\-]+/', trim($name));
        $words = array_values(array_filter($words));

        if (count($words) >= 2) {
            return strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
        }

        return strtoupper(mb_substr($words[0], 0, 2));
    }
}
