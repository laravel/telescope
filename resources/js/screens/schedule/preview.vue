<script type="text/ecmascript-6">
export default {
    data(){
        return {
            entry: null,
            batch: [],
        };
    }
}
</script>

<template>
    <preview-screen title="Scheduled Command Details" resource="schedule" :id="$route.params.id">
        <template #summary="slotProps">
            <div class="entry-summary">
                <h2>{{ slotProps.entry.content.description || slotProps.entry.content.command }}</h2>

                <div class="entry-summary-meta">
                    <code>{{ slotProps.entry.content.expression }}</code>
                </div>
            </div>
        </template>

        <template #table-parameters="slotProps">
            <tr>
                <td class="table-fit text-muted">Command</td>
                <td>
                    <code>{{ slotProps.entry.content.command || '-' }}</code>
                </td>
            </tr>

            <tr>
                <td class="table-fit text-muted">User</td>
                <td>
                    {{ slotProps.entry.content.user || '-' }}
                </td>
            </tr>

            <tr>
                <td class="table-fit text-muted">Timezone</td>
                <td>
                    {{ slotProps.entry.content.timezone || '-' }}
                </td>
            </tr>
        </template>

        <template #after-attributes-card="slotProps">
            <div v-if="slotProps.entry.content.output">
                <div class="card mt-4 overflow-hidden">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link active">Output</a>
                        </li>
                    </ul>

                    <copy-clipboard :data="slotProps.entry.content.output">
                        <pre class="code-bg p-4 mb-0 text-white">{{ slotProps.entry.content.output }}</pre>
                    </copy-clipboard>
                </div>
            </div>
        </template>
    </preview-screen>
</template>
