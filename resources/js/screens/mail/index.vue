<script type="text/ecmascript-6">
import _ from 'lodash';

export default {
    methods: {
        recipientsCount(entry){
            return _.union((entry.content.to ? Object.keys(entry.content.to) : []),
                    (entry.content.cc ? Object.keys(entry.content.cc) : []),
                    (entry.content.bcc ? Object.keys(entry.content.bcc) : []),
                    (entry.content.replyTo ? Object.keys(entry.content.replyTo) : [])).length;
        }
    }
}
</script>

<template>
    <index-screen title="Mail" resource="mail">
        <template #table-header>
            <tr>
                <th scope="col">Mailable</th>
                <th scope="col" class="text-right">Recipients</th>
                <th scope="col">Happened</th>
                <th scope="col"></th>
            </tr>
        </template>

        <template #row="slotProps">
            <td class="table-main">
                <span :title="slotProps.entry.content.mailable">{{
                    truncate(slotProps.entry.content.mailable || '-', 300)
                }}</span>

                <span class="badge badge-secondary ml-2" v-if="slotProps.entry.content.queued"> Queued </span>

                <br />

                <small class="text-muted" :title="slotProps.entry.content.subject">
                    Subject: {{ truncate(slotProps.entry.content.subject, 300) }}
                </small>
            </td>

            <td data-label="Recipients" class="table-fit text-right text-muted">
                {{ recipientsCount(slotProps.entry) }}
            </td>

            <td
                class="table-fit text-muted"
                :data-timeago="slotProps.entry.created_at"
                :title="slotProps.entry.created_at"
            >
                {{ timeAgo(slotProps.entry.created_at) }}
            </td>

            <td class="table-fit">
                <router-link
                    :to="{
                        name: 'mail-preview',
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
