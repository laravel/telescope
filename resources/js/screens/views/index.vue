<script type="text/ecmascript-6">
import StylesMixin from './../../mixins/entriesStyles';

export default {
    mixins: [
        StylesMixin,
    ],
}
</script>

<template>
    <index-screen title="Views" resource="views">
        <template #table-header>
            <tr>
                <th scope="col">Name</th>
                <th scope="col" class="text-right">Composers</th>
                <th scope="col">Happened</th>
                <th scope="col"></th>
            </tr>
        </template>

        <template #row="slotProps">
            <td class="table-main">
                {{ slotProps.entry.content.name }} <br />
                <small class="text-muted">{{ truncate(slotProps.entry.content.path, 300) }}</small>
            </td>

            <td data-label="Composers" class="table-fit text-right text-muted">
                {{ slotProps.entry.content.composers ? slotProps.entry.content.composers.length : 0 }}
            </td>

            <td class="table-fit text-muted" :data-timeago="slotProps.entry.created_at">
                {{ timeAgo(slotProps.entry.created_at) }}
            </td>

            <td class="table-fit">
                <router-link
                    :to="{
                        name: 'view-preview',
                        params: { id: slotProps.entry.id },
                    }"
                    class="control-action"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z"
                            clip-rule="evenodd"
                        />
                    </svg>
                </router-link>
            </td>
        </template>
    </index-screen>
</template>
