<script type="text/ecmascript-6">
export default {
    data(){
        return {
            entry: null,
            batch: [],
        };
    },
}
</script>

<template>
    <preview-screen title="Notification Details" resource="notifications" :id="$route.params.id">
        <template #summary="slotProps">
            <div class="entry-summary">
                <h2>{{ slotProps.entry.content.notification }}</h2>

                <div class="entry-summary-meta">
                    <span class="badge badge-secondary" v-if="slotProps.entry.content.queued">Queued</span>
                    <span class="badge">{{ slotProps.entry.content.channel }}</span>
                </div>
            </div>
        </template>

        <template #table-parameters="slotProps">
            <tr>
                <td class="table-fit text-muted">Notifiable</td>
                <td>
                    {{ slotProps.entry.content.notifiable }}
                </td>
            </tr>
        </template>
    </preview-screen>
</template>
