<div
    x-show="mobileMenu"
    x-transition
    role="dialog"
    aria-modal="true"
    class="fixed inset-0 z-50 bg-white px-6 py-6 lg:hidden"
>
    <div class="flex justify-between items-center">
        <img src="{{ $omj['company_logo'] }}" class="h-8">
        <button @click="mobileMenu = false">
            <x-icon.close class="h-6 w-6"/>
        </button>
    </div>

    <nav class="mt-8 space-y-4">
        <x-mobile.menu title="Articles & Issues">
            <x-mobile.link route="issues.current" label="Latest Issue"/>
            <x-mobile.link route="issues.online" label="Online First"/>
            <x-mobile.link route="issues.supplements" label="Supplements"/>
            <x-mobile.link route="issues.archive" label="Browse Archive"/>
        </x-mobile.menu>

        <x-mobile.link route="reviewers.guidelines" label="For Reviewers"/>
        <x-mobile.menu title="About">
            <x-mobile.link route="about" label="About"/>
            <x-mobile.link route="editorial.board" label="Editorial Board"/>
            <x-mobile.link route="editors.choice" label="Editor's Choice"/>
            <x-mobile.link route="faq" label="FAQ"/>
        </x-mobile.menu>

        <x-mobile.link route="contact" label="Contact"/>
        <x-mobile.link external href="https://www.editorialmanager.com/omj/default.aspx" label="Submit Manuscript"/>
        <x-mobile.link route="author.guidelines" label="Author Guidelines"/>
    </nav>
</div>
